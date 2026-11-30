<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class XenditPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected Product $product;

    protected Category $category;

    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::create([
            'name' => 'Customer Test',
            'email' => 'customer.test@example.com',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);
        $this->actingAs($this->customer);

        $this->category = Category::create([
            'name' => 'Merchandise',
            'slug' => 'merchandise',
            'type' => 'barang',
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Topi Baret Menwa',
            'slug' => 'topi-baret-menwa',
            'type' => 'barang',
            'price' => 75000,
            'price_label' => 'Rp75.000',
            'stock' => 10,
            'orders_count' => 0,
            'is_active' => true,
        ]);
    }

    public function test_webhook_rejects_invalid_callback_token(): void
    {
        Config::set('services.xendit.webhook_token', 'valid-secret-token-123');

        $order = Order::create([
            'order_code' => 'ORD-TEST-001',
            'customer_name' => 'Budi',
            'customer_phone' => '08123456789',
            'total_amount' => 75000,
            'status' => 'pending',
            'payment_method' => 'qris',
        ]);

        $response = $this->withHeaders([
            'x-callback-token' => 'wrong-token',
        ])->postJson('/webhook/xendit', [
            'external_id' => 'ORD-TEST-001',
            'status' => 'PAID',
            'amount' => 75000,
        ]);

        $response->assertStatus(401);
        $this->assertEquals('pending', $order->fresh()->status);
    }

    public function test_webhook_accepts_valid_callback_token_and_marks_order_as_paid(): void
    {
        Config::set('services.xendit.webhook_token', 'valid-secret-token-123');

        $order = Order::create([
            'order_code' => 'ORD-TEST-002',
            'customer_name' => 'Siti',
            'customer_phone' => '08123456789',
            'total_amount' => 75000,
            'status' => 'pending',
            'payment_method' => 'qris',
        ]);

        $response = $this->withHeaders([
            'x-callback-token' => 'valid-secret-token-123',
        ])->postJson('/webhook/xendit', [
            'id' => 'inv_test_123',
            'external_id' => 'ORD-TEST-002',
            'status' => 'PAID',
            'amount' => 75000,
        ]);

        $response->assertStatus(200);
        $this->assertEquals('paid', $order->fresh()->status);
        $this->assertEquals('inv_test_123', $order->fresh()->xendit_invoice_id);
    }

    public function test_webhook_acknowledges_unknown_order_without_changes(): void
    {
        Config::set('services.xendit.webhook_token', 'valid-secret-token-123');

        $response = $this->withHeaders([
            'x-callback-token' => 'valid-secret-token-123',
        ])->postJson('/webhook/xendit', [
            'id' => '579c8d61f23fa4ca35e52da4',
            'external_id' => 'invoice_123124123', // Payload "Test" dari dashboard Xendit
            'status' => 'PAID',
            'amount' => 50000,
        ]);

        $response->assertStatus(200);
        $this->assertEquals(0, Order::count());
    }

    public function test_webhook_rejects_amount_mismatch(): void
    {
        Config::set('services.xendit.webhook_token', 'valid-secret-token-123');

        $order = Order::create([
            'order_code' => 'ORD-TEST-003',
            'customer_name' => 'Andi',
            'customer_phone' => '08123456789',
            'total_amount' => 75000,
            'status' => 'pending',
            'payment_method' => 'qris',
        ]);

        $response = $this->withHeaders([
            'x-callback-token' => 'valid-secret-token-123',
        ])->postJson('/webhook/xendit', [
            'external_id' => 'ORD-TEST-003',
            'status' => 'PAID',
            'amount' => 50000, // Mismatched amount
        ]);

        $response->assertStatus(422);
        $this->assertEquals('pending', $order->fresh()->status);
    }

    public function test_webhook_restores_stock_on_expired_status(): void
    {
        Config::set('services.xendit.webhook_token', 'valid-secret-token-123');

        $order = Order::create([
            'order_code' => 'ORD-TEST-004',
            'customer_name' => 'Dewi',
            'customer_phone' => '08123456789',
            'total_amount' => 150000,
            'status' => 'pending',
            'payment_method' => 'va',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'item_type' => 'barang',
            'item_id' => $this->product->id,
            'item_name' => $this->product->name,
            'price' => $this->product->price,
            'qty' => 2,
        ]);

        // Simulasi stok sudah berkurang saat checkout
        $this->product->update(['stock' => 8, 'orders_count' => 2]);

        $response = $this->withHeaders([
            'x-callback-token' => 'valid-secret-token-123',
        ])->postJson('/webhook/xendit', [
            'external_id' => 'ORD-TEST-004',
            'status' => 'EXPIRED',
            'amount' => 150000,
        ]);

        $response->assertStatus(200);
        $this->assertEquals('expired', $order->fresh()->status);
        // Stok dikembalikan ke 10, orders_count dikembalikan ke 0
        $this->assertEquals(10, $this->product->fresh()->stock);
        $this->assertEquals(0, $this->product->fresh()->orders_count);
    }

    public function test_checkout_fails_and_restores_stock_when_secret_key_is_empty(): void
    {
        Config::set('services.xendit.secret_key', '');

        $initialStock = $this->product->stock;

        $response = $this->post('/checkout/process', [
            'mode' => 'single',
            'product_id' => $this->product->id,
            'qty' => 2,
            'customer_name' => 'Ahmad',
            'customer_phone' => '08123456789',
            'payment_method' => 'qris',
        ]);

        $response->assertSessionHasErrors();
        // Stok tidak berkurang karena di-restore saat gateway gagal
        $this->assertEquals($initialStock, $this->product->fresh()->stock);
    }

    public function test_checkout_creates_invoice_and_redirects_to_invoice_url(): void
    {
        Config::set('services.xendit.secret_key', 'xnd_development_dummy_key');

        Http::fake([
            'https://api.xendit.co/v2/invoices' => Http::response([
                'id' => 'inv_xendit_abc123',
                'invoice_url' => 'https://checkout-staging.xendit.co/v2/inv_xendit_abc123',
                'status' => 'PENDING',
            ], 200),
        ]);

        $response = $this->post('/checkout/process', [
            'mode' => 'single',
            'product_id' => $this->product->id,
            'qty' => 1,
            'customer_name' => 'Bambang',
            'customer_phone' => '08123456789',
            'payment_method' => 'qris',
        ]);

        $response->assertRedirect('https://checkout-staging.xendit.co/v2/inv_xendit_abc123');

        $order = Order::latest()->first();
        $this->assertEquals('inv_xendit_abc123', $order->xendit_invoice_id);
        $this->assertEquals('https://checkout-staging.xendit.co/v2/inv_xendit_abc123', $order->xendit_invoice_url);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals(9, $this->product->fresh()->stock);
    }

    public function test_checkout_manual_transfer_preserves_pending_status_and_redirects_to_success(): void
    {
        $response = $this->post('/checkout/process', [
            'mode' => 'single',
            'product_id' => $this->product->id,
            'qty' => 1,
            'customer_name' => 'Eko',
            'customer_phone' => '08123456789',
            'payment_method' => 'manual_transfer',
        ]);

        $order = Order::latest()->first();
        $response->assertRedirect(route('checkout.success', $order->id));
        $this->assertEquals('pending', $order->status);
        $this->assertEquals(9, $this->product->fresh()->stock);
    }

    public function test_checkout_cod_preserves_pending_status_and_redirects_to_success(): void
    {
        $response = $this->post('/checkout/process', [
            'mode' => 'single',
            'product_id' => $this->product->id,
            'qty' => 1,
            'customer_name' => 'Fajar',
            'customer_phone' => '08123456789',
            'payment_method' => 'cod',
        ]);

        $order = Order::latest()->first();
        $response->assertRedirect(route('checkout.success', $order->id));
        $this->assertEquals('pending', $order->status);
        $this->assertEquals('cod', $order->payment_method);
        $this->assertEquals(9, $this->product->fresh()->stock);
    }

    public function test_success_page_does_not_mark_order_as_paid(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_code' => 'ORD-TEST-005',
            'customer_name' => 'Gita',
            'customer_phone' => '08123456789',
            'total_amount' => 75000,
            'status' => 'pending',
            'payment_method' => 'qris',
        ]);

        $response = $this->get(route('checkout.success', $order->id));
        $response->assertStatus(200);
        $response->assertSee('Menunggu Pembayaran');

        // Pastikan status di database tetap pending
        $this->assertEquals('pending', $order->fresh()->status);
    }

    public function test_success_page_shows_paid_state_with_order_items(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_code' => 'ORD-TEST-006',
            'customer_name' => 'Hana',
            'customer_phone' => '08123456789',
            'total_amount' => 150000,
            'status' => 'paid',
            'payment_method' => 'qris',
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'item_type' => 'barang',
            'item_id' => $this->product->id,
            'item_name' => 'Topi Baret Menwa',
            'price' => 75000,
            'qty' => 2,
        ]);

        $response = $this->get(route('checkout.success', $order->id));

        $response->assertStatus(200);
        $response->assertSee('Pembayaran Berhasil');
        $response->assertSee('Lunas');
        $response->assertSee('Topi Baret Menwa');
        $response->assertSee('Rp150.000');
        $response->assertDontSee('Memeriksa status pembayaran');
    }

    public function test_checkout_limits_invoice_to_selected_payment_channel(): void
    {
        Config::set('services.xendit.secret_key', 'xnd_development_dummy_key');

        Http::fake([
            'https://api.xendit.co/v2/invoices' => Http::response([
                'id' => 'inv_xendit_va',
                'invoice_url' => 'https://checkout-staging.xendit.co/v2/inv_xendit_va',
            ], 200),
        ]);

        $this->post('/checkout/process', [
            'mode' => 'single',
            'product_id' => $this->product->id,
            'qty' => 1,
            'customer_name' => 'Indra',
            'customer_phone' => '08123456789',
            'payment_method' => 'va',
            'payment_channel' => 'bca_va',
        ])->assertRedirect('https://checkout-staging.xendit.co/v2/inv_xendit_va');

        Http::assertSent(fn ($request) => $request['payment_methods'] === ['BCA']);
    }

    public function test_checkout_retries_with_all_methods_when_selected_method_is_unavailable(): void
    {
        Config::set('services.xendit.secret_key', 'xnd_development_dummy_key');

        Http::fake([
            'https://api.xendit.co/v2/invoices' => Http::sequence()
                ->push(['error_code' => 'UNAVAILABLE_PAYMENT_METHOD_ERROR', 'message' => 'Payment method not activated'], 400)
                ->push([
                    'id' => 'inv_xendit_all',
                    'invoice_url' => 'https://checkout-staging.xendit.co/v2/inv_xendit_all',
                ], 200),
        ]);

        $this->post('/checkout/process', [
            'mode' => 'single',
            'product_id' => $this->product->id,
            'qty' => 1,
            'customer_name' => 'Joko',
            'customer_phone' => '08123456789',
            'payment_method' => 'ewallet',
            'payment_channel' => 'astrapay',
        ])->assertRedirect('https://checkout-staging.xendit.co/v2/inv_xendit_all');

        Http::assertSentCount(2);
        $this->assertEquals('pending', Order::latest()->first()->status);
        $this->assertEquals(9, $this->product->fresh()->stock);
    }

    public function test_webhook_restores_stock_on_cancelled_status(): void
    {
        Config::set('services.xendit.webhook_token', 'valid-secret-token-123');

        $order = Order::create([
            'order_code' => 'ORD-TEST-006',
            'customer_name' => 'Hendra',
            'customer_phone' => '08123456789',
            'total_amount' => 75000,
            'status' => 'pending',
            'payment_method' => 'qris',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'item_type' => 'barang',
            'item_id' => $this->product->id,
            'item_name' => $this->product->name,
            'price' => $this->product->price,
            'qty' => 1,
        ]);

        $this->product->update(['stock' => 9, 'orders_count' => 1]);

        $response = $this->withHeaders([
            'x-callback-token' => 'valid-secret-token-123',
        ])->postJson('/webhook/xendit', [
            'external_id' => 'ORD-TEST-006',
            'status' => 'CANCELLED',
            'amount' => 75000,
        ]);

        $response->assertStatus(200);
        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals(10, $this->product->fresh()->stock);
        $this->assertEquals(0, $this->product->fresh()->orders_count);
    }

    public function test_webhook_does_not_regress_status_for_already_successful_order(): void
    {
        Config::set('services.xendit.webhook_token', 'valid-secret-token-123');

        $order = Order::create([
            'order_code' => 'ORD-TEST-007',
            'customer_name' => 'Intan',
            'customer_phone' => '08123456789',
            'total_amount' => 75000,
            'status' => 'selesai',
            'payment_method' => 'qris',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'item_type' => 'barang',
            'item_id' => $this->product->id,
            'item_name' => $this->product->name,
            'price' => $this->product->price,
            'qty' => 1,
        ]);

        $this->product->update(['stock' => 9, 'orders_count' => 1]);

        // Kirim status EXPIRED setelah order selesai
        $response = $this->withHeaders([
            'x-callback-token' => 'valid-secret-token-123',
        ])->postJson('/webhook/xendit', [
            'external_id' => 'ORD-TEST-007',
            'status' => 'EXPIRED',
            'amount' => 75000,
        ]);

        $response->assertStatus(200);
        $this->assertEquals('selesai', $order->fresh()->status);
        // Stok tidak berubah / tidak direstore kembali
        $this->assertEquals(9, $this->product->fresh()->stock);
    }

    public function test_webhook_fails_in_production_if_webhook_token_is_not_configured(): void
    {
        Config::set('services.xendit.webhook_token', '');
        $this->app->detectEnvironment(fn () => 'production');

        $order = Order::create([
            'order_code' => 'ORD-TEST-008',
            'customer_name' => 'Joko',
            'customer_phone' => '08123456789',
            'total_amount' => 75000,
            'status' => 'pending',
            'payment_method' => 'qris',
        ]);

        $response = $this->postJson('/webhook/xendit', [
            'external_id' => 'ORD-TEST-008',
            'status' => 'PAID',
            'amount' => 75000,
        ]);

        $response->assertStatus(500);
        $this->assertEquals('pending', $order->fresh()->status);
    }

    public function test_success_page_automatically_syncs_paid_status_from_xendit(): void
    {
        Config::set('services.xendit.secret_key', 'test_secret_key');

        $order = Order::create([
            'order_code' => 'ORD-SYNC-001',
            'user_id' => $this->customer->id,
            'customer_name' => 'Lisa',
            'customer_phone' => '08123456789',
            'total_amount' => 500,
            'status' => 'pending',
            'payment_method' => 'qris',
            'xendit_invoice_id' => 'inv_sync_123',
        ]);

        Http::fake([
            'https://api.xendit.co/v2/invoices/inv_sync_123' => Http::response([
                'id' => 'inv_sync_123',
                'status' => 'PAID',
            ], 200),
        ]);

        $response = $this->get(route('checkout.success', $order));

        $response->assertStatus(200);
        $response->assertSee('Pembayaran Berhasil');
        $this->assertEquals('paid', $order->fresh()->status);
    }
}

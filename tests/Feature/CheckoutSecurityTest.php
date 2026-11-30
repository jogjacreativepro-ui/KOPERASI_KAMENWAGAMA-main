<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected Product $product;

    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $category = Category::create([
            'name' => 'Merchandise',
            'slug' => 'merchandise',
            'type' => 'barang',
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kemeja Batik Menwa',
            'slug' => 'kemeja-batik-menwa',
            'type' => 'barang',
            'price' => 120000,
            'price_label' => 'Rp120.000',
            'stock' => 20,
            'orders_count' => 0,
            'is_active' => true,
        ]);

        $this->customer = User::create([
            'name' => 'Customer Tetap',
            'email' => 'customer.tetap@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
    }

    public function test_owner_can_access_their_own_order_status_page(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_code' => 'ORD-OWNER-SUCCESS-01',
            'customer_name' => 'Customer Tetap',
            'customer_phone' => '08123456789',
            'customer_email' => 'customer.tetap@example.com',
            'total_amount' => 120000,
            'status' => 'pending',
            'payment_method' => 'manual_transfer',
        ]);

        $response = $this->actingAs($this->customer)->get(route('checkout.success', $order->id));

        $response->assertStatus(200);
        $response->assertSee('ORD-OWNER-SUCCESS-01');
    }

    public function test_another_logged_in_user_cannot_access_another_users_order(): void
    {
        $attacker = User::create([
            'name' => 'Pengguna Lain',
            'email' => 'attacker@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_code' => 'ORD-SECRET-01',
            'customer_name' => 'Customer Tetap',
            'customer_phone' => '08123456789',
            'customer_email' => 'customer.tetap@example.com',
            'total_amount' => 120000,
            'status' => 'pending',
            'payment_method' => 'manual_transfer',
        ]);

        // Pengguna lain mencoba mengakses status pesanan pemilik -> 403 Forbidden
        $response = $this->actingAs($attacker)->get(route('checkout.success', $order->id));
        $response->assertStatus(403);

        $failedResponse = $this->actingAs($attacker)->get(route('checkout.failed', $order->id));
        $failedResponse->assertStatus(403);
    }

    public function test_checkout_authorizes_session_and_can_access_order_status(): void
    {
        $response = $this->actingAs($this->customer)->post('/checkout/process', [
            'mode' => 'single',
            'product_id' => $this->product->id,
            'qty' => 1,
            'customer_name' => 'Customer Tetap',
            'customer_phone' => '08987654321',
            'customer_email' => 'customer.tetap@example.com',
            'payment_method' => 'manual_transfer',
        ]);

        $order = Order::latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals($this->customer->id, $order->user_id);

        $response->assertRedirect(route('checkout.success', $order->id));

        // Karena sesi pemesan memiliki otorisasi, akses ke halaman sukses berhasil 200 OK
        $successResponse = $this->get(route('checkout.success', $order->id));
        $successResponse->assertStatus(200);
        $successResponse->assertSee($order->order_code);
    }

    public function test_guest_order_can_be_accessed_via_session_authorization(): void
    {
        // Pesanan tanpa user_id (misal pesanan tamu / lama)
        $guestOrder = Order::create([
            'user_id' => null,
            'order_code' => 'ORD-GUEST-SESSION-01',
            'customer_name' => 'Tamu Pembeli',
            'customer_phone' => '08987654321',
            'customer_email' => 'tamu@example.com',
            'total_amount' => 120000,
            'status' => 'pending',
            'payment_method' => 'manual_transfer',
        ]);

        // Browser dengan sesi yang diotorisasi dapat melihat status pesanannya
        $response = $this->withSession(['authorized_order_ids' => [$guestOrder->id]])
            ->get(route('checkout.success', $guestOrder->id));

        $response->assertStatus(200);
        $response->assertSee('ORD-GUEST-SESSION-01');
    }

    public function test_unauthorized_visitor_cannot_access_guest_order_without_token_or_session(): void
    {
        // Pesanan tamu dibuat oleh orang lain
        $guestOrder = Order::create([
            'user_id' => null,
            'order_code' => 'ORD-GUEST-SECRET-01',
            'customer_name' => 'Orang Lain',
            'customer_phone' => '0811223344',
            'customer_email' => 'oranglain@example.com',
            'total_amount' => 120000,
            'status' => 'pending',
            'payment_method' => 'cod',
        ]);

        // Pengunjung asing mencoba menebak ID langsung tanpa sesi dan tanpa token -> 403 Forbidden
        $response = $this->get(route('checkout.success', $guestOrder->id));
        $response->assertStatus(403);

        $failedResponse = $this->get(route('checkout.failed', $guestOrder->id));
        $failedResponse->assertStatus(403);
    }

    public function test_external_access_with_valid_random_token_is_granted(): void
    {
        $guestOrder = Order::create([
            'user_id' => null,
            'order_code' => 'ORD-GUEST-TOKEN-01',
            'customer_name' => 'Tamu Token',
            'customer_phone' => '0811223344',
            'customer_email' => 'token@example.com',
            'total_amount' => 120000,
            'status' => 'pending',
            'payment_method' => 'manual_transfer',
        ]);

        $this->assertNotEmpty($guestOrder->access_token);

        // Akses dengan query parameter token yang sah -> 200 OK
        $response = $this->get(route('checkout.success', [
            'order' => $guestOrder->id,
            'token' => $guestOrder->access_token,
        ]));

        $response->assertStatus(200);
        $response->assertSee('ORD-GUEST-TOKEN-01');
    }

    public function test_access_with_invalid_or_tampered_token_is_forbidden(): void
    {
        $order = Order::create([
            'user_id' => null,
            'order_code' => 'ORD-TAMPER-TEST',
            'customer_name' => 'Korban Tamper',
            'customer_phone' => '0811223344',
            'total_amount' => 120000,
            'status' => 'pending',
            'payment_method' => 'manual_transfer',
        ]);

        // Akses dengan token palsu/tebakan penyerang -> 403 Forbidden
        $response = $this->get(route('checkout.success', [
            'order' => $order->id,
            'token' => 'invalid_random_token_guess_12345',
        ]));

        $response->assertStatus(403);
    }

    public function test_xendit_redirect_works_even_if_browser_session_is_lost(): void
    {
        Config::set('services.xendit.secret_key', 'dummy_key');

        Http::fake([
            'https://api.xendit.co/v2/invoices' => Http::response([
                'id' => 'inv_test_xendit_123',
                'invoice_url' => 'https://checkout.xendit.co/web/inv_test_xendit_123',
            ], 200),
        ]);

        $this->actingAs($this->customer)->post('/checkout/process', [
            'mode' => 'single',
            'product_id' => $this->product->id,
            'qty' => 1,
            'customer_name' => 'Pembeli Xendit',
            'customer_phone' => '08123456789',
            'payment_method' => 'qris',
        ]);

        $order = Order::latest()->first();
        $this->assertNotNull($order);
        $this->assertNotEmpty($order->access_token);

        // Simulasi Xendit payload: periksa bahwa callback url mengandung token acak yang aman
        Http::assertSent(function ($request) use ($order) {
            $data = $request->data();
            $expectedParam = 'token='.$order->access_token;

            return str_contains($data['success_redirect_url'], $expectedParam)
                && str_contains($data['failure_redirect_url'], $expectedParam);
        });

        // Simulasi sesi browser hilang (misal saat redirect kembali dari Xendit di tab/browser baru)
        $this->flushSession();

        // Xendit me-redirect browser kembali ke success_redirect_url yang membawa token
        $redirectUrlWithToken = route('checkout.success', [
            'order' => $order->id,
            'token' => $order->access_token,
        ]);

        $response = $this->get($redirectUrlWithToken);
        $response->assertStatus(200);
        $response->assertSee($order->order_code);
    }

    public function test_admin_can_access_any_order_status_page(): void
    {
        $order = Order::create([
            'user_id' => null,
            'order_code' => 'ORD-ADMIN-VIEW-TEST',
            'customer_name' => 'Pelanggan Apapun',
            'customer_phone' => '0811223344',
            'total_amount' => 120000,
            'status' => 'pending',
            'payment_method' => 'cod',
        ]);

        // Akses sebagai admin (sesi is_admin = true)
        $response = $this->withSession(['is_admin' => true])->get(route('checkout.success', $order->id));
        $response->assertStatus(200);
        $response->assertSee('ORD-ADMIN-VIEW-TEST');
    }

    public function test_access_token_cannot_be_manipulated_via_mass_assignment(): void
    {
        $order = Order::create([
            'order_code' => 'ORD-MASS-ASSIGN-TEST',
            'customer_name' => 'Penyerang Mass Assignment',
            'customer_phone' => '08123456789',
            'total_amount' => 50000,
            'status' => 'pending',
            'payment_method' => 'cod',
            'access_token' => 'attacker_crafted_fake_token_123',
        ]);

        // Token yang dimasukkan lewat mass assignment harus diabaikan,
        // dan digantikan oleh token acak aman yang dibuat otomatis oleh model
        $this->assertNotEquals('attacker_crafted_fake_token_123', $order->access_token);
        $this->assertEquals(40, strlen($order->access_token));
    }

    public function test_access_token_is_hidden_from_json_serialization(): void
    {
        $order = Order::create([
            'order_code' => 'ORD-JSON-HIDE-TEST',
            'customer_name' => 'User JSON',
            'customer_phone' => '08123456789',
            'total_amount' => 50000,
            'status' => 'pending',
            'payment_method' => 'cod',
        ]);

        $this->assertNotEmpty($order->access_token);

        $json = $order->toJson();
        $array = $order->toArray();

        // access_token tidak boleh muncul di serialisasi JSON maupun Array (mencegah kebocoran API)
        $this->assertArrayNotHasKey('access_token', $array);
        $this->assertStringNotContainsString('access_token', $json);
        $this->assertStringNotContainsString($order->access_token, $json);
    }

    public function test_legacy_order_without_token_generates_token_and_can_be_processed(): void
    {
        // Simulasi pesanan lama di database yang memiliki access_token null
        $order = Order::create([
            'order_code' => 'ORD-LEGACY-NULL-TOKEN',
            'customer_name' => 'Pelanggan Sangat Lama',
            'customer_phone' => '08123456789',
            'total_amount' => 50000,
            'status' => 'pending',
            'payment_method' => 'manual_transfer',
        ]);

        // Paksa null di database untuk mensimulasikan data lama
        DB::table('orders')->where('id', $order->id)->update(['access_token' => null]);
        $order->refresh();
        $this->assertNull($order->access_token);

        // Saat dipanggil getAccessToken(), token baru otomatis di-generate dan disimpan secara idempotent
        $token = $order->getAccessToken();
        $this->assertEquals(40, strlen($token));
        $this->assertEquals($token, $order->fresh()->access_token);

        // Pesanan lama dapat diproses, dilihat statusnya via token, dan tidak hilang
        $response = $this->get(route('checkout.success', ['order' => $order->id, 'token' => $token]));
        $response->assertStatus(200);
        $response->assertSee('ORD-LEGACY-NULL-TOKEN');
    }
}

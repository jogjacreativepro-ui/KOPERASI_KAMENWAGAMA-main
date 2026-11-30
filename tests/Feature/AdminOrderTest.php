<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_orders(): void
    {
        $response = $this->get(route('admin.orders.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_orders_list(): void
    {
        $order = Order::create([
            'order_code' => 'ORD-TEST-001',
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.com',
            'total_amount' => 75000,
            'status' => 'pending',
            'payment_method' => 'qris',
        ]);

        $response = $this->withSession(['is_admin' => true])
            ->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertSee('ORD-TEST-001');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Daftar Pesanan');
    }

    public function test_admin_orders_list_pagination_does_not_error_when_more_than_20_orders(): void
    {
        for ($i = 1; $i <= 25; $i++) {
            Order::create([
                'order_code' => 'ORD-PAGE-'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'customer_name' => "Pelanggan {$i}",
                'customer_phone' => '08123456789'.$i,
                'customer_email' => "user{$i}@example.com",
                'total_amount' => 50000,
                'status' => 'paid',
                'payment_method' => 'qris',
            ]);
        }

        $response = $this->withSession(['is_admin' => true])
            ->get(route('admin.orders.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_view_order_detail(): void
    {
        $category = Category::create([
            'name' => 'Atribut',
            'slug' => 'atribut',
            'type' => 'barang',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kaos Menwa',
            'slug' => 'kaos-menwa',
            'price' => 100000,
            'price_label' => 'Rp 100.000',
            'stock' => 10,
            'type' => 'barang',
            'description' => 'Kaos resmi',
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-DETAIL-001',
            'customer_name' => 'Siti Rahma',
            'customer_phone' => '08987654321',
            'customer_email' => 'siti@example.com',
            'customer_address' => 'Jl. Kaliurang KM 5',
            'total_amount' => 200000,
            'status' => 'paid',
            'payment_method' => 'qris',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'item_type' => 'barang',
            'item_id' => $product->id,
            'item_name' => 'Kaos Menwa',
            'price' => 100000,
            'qty' => 2,
        ]);

        $response = $this->withSession(['is_admin' => true])
            ->get(route('admin.orders.show', $order));

        $response->assertStatus(200);
        $response->assertSee('ORD-DETAIL-001');
        $response->assertSee('Siti Rahma');
        $response->assertSee('Kaos Menwa');
    }

    public function test_admin_can_update_order_status(): void
    {
        $category = Category::create([
            'name' => 'Atribut',
            'slug' => 'atribut',
            'type' => 'barang',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Stiker Menwa',
            'slug' => 'stiker-menwa',
            'price' => 10000,
            'price_label' => 'Rp 10.000',
            'stock' => 50,
            'type' => 'barang',
            'description' => 'Stiker',
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-STATUS-001',
            'customer_name' => 'Doni',
            'customer_phone' => '08123456788',
            'total_amount' => 10000,
            'status' => 'pending',
            'payment_method' => 'cod',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'item_type' => 'barang',
            'item_id' => $product->id,
            'item_name' => 'Stiker Menwa',
            'price' => 10000,
            'qty' => 1,
        ]);

        $response = $this->withSession(['is_admin' => true])
            ->put(route('admin.orders.update_status', $order), [
                'status' => 'diproses',
            ]);

        $response->assertRedirect(route('admin.orders.show', $order));
        $this->assertEquals('diproses', $order->fresh()->status);
    }

    public function test_admin_can_access_order_by_order_code_or_id(): void
    {
        $order = Order::create([
            'order_code' => 'ORD-CODE-999',
            'customer_name' => 'Andi',
            'customer_phone' => '08123456799',
            'total_amount' => 50000,
            'status' => 'pending',
            'payment_method' => 'cod',
        ]);

        // Akses via ID
        $responseId = $this->withSession(['is_admin' => true])
            ->get(route('admin.orders.show', $order->id));
        $responseId->assertStatus(200);

        // Akses via Order Code
        $responseCode = $this->withSession(['is_admin' => true])
            ->get(route('admin.orders.show', 'ORD-CODE-999'));
        $responseCode->assertStatus(200);
    }
}

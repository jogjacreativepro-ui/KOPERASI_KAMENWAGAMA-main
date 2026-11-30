<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Baru');
    }

    public function test_customers_can_register_with_valid_data(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Kaliurang KM 5, Sleman, DI Yogyakarta',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('customer.profile'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('Budi Santoso', $user->name);
        $this->assertEquals('081234567890', $user->phone);
        $this->assertEquals('Jl. Kaliurang KM 5, Sleman, DI Yogyakarta', $user->address);
        $this->assertEquals('customer', $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_registration_validates_required_fields(): void
    {
        $response = $this->post('/register', [
            'name' => '',
            'email' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }

    public function test_registration_validates_password_confirmation(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different_password',
        ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertGuest();
    }

    public function test_registration_prevents_duplicate_email(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $response = $this->post('/register', [
            'name' => 'New Person',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Akun');
    }

    public function test_customers_can_login_with_valid_credentials(): void
    {
        $user = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
        ]);

        $response = $this->post('/login', [
            'email' => 'siti@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('customer.profile'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_customers_cannot_login_with_invalid_password(): void
    {
        User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
        ]);

        $response = $this->post('/login', [
            'email' => 'siti@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_customer_can_logout(): void
    {
        $user = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
        ]);

        $this->actingAs($user);

        $response = $this->post('/logout');

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_guest_cannot_access_profile_page(): void
    {
        $response = $this->get('/profil');

        $response->assertRedirect('/login');
    }

    public function test_customer_can_view_their_profile_and_orders(): void
    {
        $user = User::create([
            'name' => 'Rahmat Hidayat',
            'email' => 'rahmat@example.com',
            'phone' => '08987654321',
            'address' => 'Jl. Colombo No. 1, Yogyakarta',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
        ]);

        Order::create([
            'user_id' => $user->id,
            'order_code' => 'ORD-TEST-CUST-1',
            'customer_name' => 'Rahmat Hidayat',
            'customer_phone' => '08987654321',
            'customer_email' => 'rahmat@example.com',
            'customer_address' => 'Jl. Colombo No. 1, Yogyakarta',
            'total_amount' => 150000,
            'status' => 'paid',
            'payment_method' => 'qris',
        ]);

        $response = $this->actingAs($user)->get('/profil');

        $response->assertStatus(200);
        $response->assertSee('Rahmat Hidayat');
        $response->assertSee('rahmat@example.com');
        $response->assertSee('ORD-TEST-CUST-1');
        $response->assertSee('Rp150.000');
    }

    public function test_customer_can_update_their_profile_and_shipping_address(): void
    {
        $user = User::create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '08111111111',
            'address' => 'Old Address',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
        ]);

        $response = $this->actingAs($user)->put('/profil', [
            'name' => 'New Name',
            'email' => 'new@example.com',
            'phone' => '08222222222',
            'address' => 'New Shipping Address, Yogyakarta',
        ]);

        $response->assertSessionHas('success');
        $user->refresh();
        $this->assertEquals('New Name', $user->name);
        $this->assertEquals('new@example.com', $user->email);
        $this->assertEquals('08222222222', $user->phone);
        $this->assertEquals('New Shipping Address, Yogyakarta', $user->address);
    }

    public function test_customer_can_update_their_password(): void
    {
        $user = User::create([
            'name' => 'Dewi',
            'email' => 'dewi@example.com',
            'password' => Hash::make('old-password-123'),
            'role' => 'customer',
        ]);

        $response = $this->actingAs($user)->put('/profil/password', [
            'current_password' => 'old-password-123',
            'password' => 'new-secure-password-456',
            'password_confirmation' => 'new-secure-password-456',
        ]);

        $response->assertSessionHas('password_success');
        $user->refresh();
        $this->assertTrue(Hash::check('new-secure-password-456', $user->password));
    }

    public function test_customer_cannot_update_password_with_incorrect_current_password(): void
    {
        $user = User::create([
            'name' => 'Dewi',
            'email' => 'dewi@example.com',
            'password' => Hash::make('old-password-123'),
            'role' => 'customer',
        ]);

        $response = $this->actingAs($user)->put('/profil/password', [
            'current_password' => 'wrong-current-password',
            'password' => 'new-secure-password-456',
            'password_confirmation' => 'new-secure-password-456',
        ]);

        $response->assertSessionHasErrors('current_password');
        $user->refresh();
        $this->assertTrue(Hash::check('old-password-123', $user->password));
    }

    public function test_customer_cannot_access_admin_dashboard_or_admin_pages(): void
    {
        $customer = User::create([
            'name' => 'Customer Regular',
            'email' => 'cust@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)->get('/admin/dashboard');

        // Customer yang login tanpa sesi admin harus ditolak
        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');

        // Cek halaman admin produk juga diblokir
        $responseProduk = $this->actingAs($customer)->get('/admin/produk');
        $responseProduk->assertRedirect(route('home'));
    }

    public function test_admin_with_admin_session_can_access_admin_dashboard(): void
    {
        $response = $this->withSession(['is_admin' => true])->get('/admin/dashboard');

        $response->assertStatus(200);
    }

    public function test_guest_sees_masuk_and_daftar_buttons_on_navigation(): void
    {
        $responseHome = $this->get('/');
        $responseHome->assertStatus(200);
        $responseHome->assertSee('Masuk');
        $responseHome->assertSee('Daftar');
        $responseHome->assertSee(route('login'));
        $responseHome->assertSee(route('register'));
        $responseHome->assertDontSee('Akun Saya');

        $responseProduk = $this->get('/produk');
        $responseProduk->assertStatus(200);
        $responseProduk->assertSee('Masuk');
        $responseProduk->assertSee('Daftar');

        $responseJasa = $this->get('/jasa');
        $responseJasa->assertStatus(200);
        $responseJasa->assertSee('Masuk');
        $responseJasa->assertSee('Daftar');
    }

    public function test_authenticated_customer_sees_akun_saya_and_keluar_buttons_on_navigation(): void
    {
        $customer = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.nav@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $responseHome = $this->actingAs($customer)->get('/');
        $responseHome->assertStatus(200);
        $responseHome->assertSee('Akun Saya');
        $responseHome->assertSee('Keluar');
        $responseHome->assertSee(route('customer.profile'));
        $responseHome->assertSee(route('logout'));
        $responseHome->assertDontSee('hdr-btn-login');

        $responseProduk = $this->actingAs($customer)->get('/produk');
        $responseProduk->assertStatus(200);
        $responseProduk->assertSee('Akun Saya');
        $responseProduk->assertSee('Keluar');

        $responseJasa = $this->actingAs($customer)->get('/jasa');
        $responseJasa->assertStatus(200);
        $responseJasa->assertSee('Akun Saya');
        $responseJasa->assertSee('Keluar');
    }

    public function test_guest_can_browse_products_and_cart_without_login(): void
    {
        $category = Category::create([
            'name' => 'Buku & Atribut',
            'slug' => 'buku-atribut',
            'type' => 'barang',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Buku Sejarah Menwa',
            'slug' => 'buku-sejarah-menwa',
            'type' => 'barang',
            'price' => 50000,
            'price_label' => 'Rp50.000',
            'stock' => 5,
            'is_active' => true,
        ]);

        // Halaman katalog produk & jasa publik
        $this->get('/produk')->assertStatus(200);
        $this->get('/jasa')->assertStatus(200);
        $this->get('/produk/'.$product->slug)->assertStatus(200);

        // Halaman keranjang juga dapat diakses tanpa login
        $this->get('/cart')->assertStatus(200);
    }

    public function test_guest_must_login_before_checkout(): void
    {
        $category = Category::create([
            'name' => 'Barang Umum',
            'slug' => 'barang-umum',
            'type' => 'barang',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kaos Kamenwagama',
            'slug' => 'kaos-kamenwagama',
            'type' => 'barang',
            'price' => 85000,
            'price_label' => 'Rp85.000',
            'stock' => 10,
            'is_active' => true,
        ]);

        // Mengakses checkout barang langsung dialihkan ke login
        $responseBeli = $this->get('/checkout/barang/'.$product->id);
        $responseBeli->assertRedirect('/login');

        // Mengakses checkout cart dialihkan ke login
        $responseCart = $this->withSession(['cart' => [$product->id => 1]])->get('/checkout/cart');
        $responseCart->assertRedirect('/login');

        // Mengakses checkout process dialihkan ke login
        $responseProcess = $this->post('/checkout/process', [
            'mode' => 'single',
            'product_id' => $product->id,
            'qty' => 1,
            'customer_name' => 'Anonim',
            'customer_phone' => '08123456789',
        ]);
        $responseProcess->assertRedirect('/login');
    }

    public function test_authenticated_customer_can_access_checkout(): void
    {
        $customer = User::create([
            'name' => 'Hendra',
            'email' => 'hendra@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $category = Category::create([
            'name' => 'Perlengkapan',
            'slug' => 'perlengkapan',
            'type' => 'barang',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Sabuk Kopel',
            'slug' => 'sabuk-kopel',
            'type' => 'barang',
            'price' => 60000,
            'price_label' => 'Rp60.000',
            'stock' => 8,
            'is_active' => true,
        ]);

        $response = $this->actingAs($customer)->get('/checkout/barang/'.$product->id);
        $response->assertStatus(200);
        $response->assertSee('Sabuk Kopel');
        $response->assertSee('Hendra');
    }

    public function test_authenticated_customer_can_view_invoice_of_their_order(): void
    {
        $customer = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'order_code' => 'ORD-20261021-TEST',
            'customer_name' => 'Siti Nurhaliza',
            'customer_phone' => '081233445566',
            'customer_email' => 'siti@example.com',
            'customer_address' => 'Jl. Gejayan No. 10, Yogyakarta',
            'total_amount' => 150000,
            'status' => 'paid',
            'payment_method' => 'qris',
        ]);

        $order->items()->create([
            'item_id' => 999,
            'item_type' => 'barang',
            'item_name' => 'Jaket Anggota Kamenwagama',
            'price' => 150000,
            'qty' => 1,
        ]);

        $response = $this->actingAs($customer)->get(route('customer.orders.invoice', $order->id));

        $response->assertStatus(200);
        $response->assertSee('INVOICE');
        $response->assertSee('ORD-20261021-TEST');
        $response->assertSee('Jaket Anggota Kamenwagama');
        $response->assertSee('LUNAS');
    }

    public function test_customer_cannot_view_another_customers_invoice(): void
    {
        $customer1 = User::create([
            'name' => 'Customer Satu',
            'email' => 'satu@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $customer2 = User::create([
            'name' => 'Customer Dua',
            'email' => 'dua@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $orderOfCustomer1 = Order::create([
            'user_id' => $customer1->id,
            'order_code' => 'ORD-20261021-SATU',
            'customer_name' => 'Customer Satu',
            'customer_phone' => '08111111111',
            'customer_email' => 'satu@example.com',
            'total_amount' => 100000,
            'status' => 'paid',
            'payment_method' => 'qris',
        ]);

        // Customer 2 mencoba melihat invoice milik customer 1 -> harus 403 Forbidden
        $response = $this->actingAs($customer2)->get(route('customer.orders.invoice', $orderOfCustomer1->id));
        $response->assertStatus(403);
    }
}

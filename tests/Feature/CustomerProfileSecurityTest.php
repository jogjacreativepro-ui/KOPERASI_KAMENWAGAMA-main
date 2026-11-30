<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerProfileSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_their_own_orders_in_profile(): void
    {
        $user = User::create([
            'name' => 'Pemilik Asli',
            'email' => 'pemilik@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_code' => 'ORD-OWNER-01',
            'customer_name' => 'Pemilik Asli',
            'customer_phone' => '08123456789',
            'customer_email' => 'pemilik@example.com',
            'total_amount' => 50000,
            'status' => 'paid',
            'payment_method' => 'qris',
        ]);

        $response = $this->actingAs($user)->get(route('customer.profile'));

        $response->assertStatus(200);
        $response->assertSee('ORD-OWNER-01');
    }

    public function test_customer_cannot_see_another_users_order_even_if_email_is_identical(): void
    {
        // User 1 memiliki pesanan sah
        $user1 = User::create([
            'name' => 'User Satu',
            'email' => 'korban@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $orderOfUser1 = Order::create([
            'user_id' => $user1->id,
            'order_code' => 'ORD-USER1-SECRET',
            'customer_name' => 'User Satu',
            'customer_phone' => '0811111111',
            'customer_email' => 'korban@example.com',
            'total_amount' => 999000,
            'status' => 'paid',
            'payment_method' => 'qris',
        ]);

        // User 2 (penyerang) mendaftar dengan akun lain, namun mencoba melihat profil
        $user2 = User::create([
            'name' => 'User Dua',
            'email' => 'penyerang@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        // Akses profil User 2 -> TIDAK BOLEH melihat pesanan milik User 1
        $response = $this->actingAs($user2)->get(route('customer.profile'));

        $response->assertStatus(200);
        $response->assertDontSee('ORD-USER1-SECRET');
    }

    public function test_unverified_customer_cannot_claim_legacy_orders_without_user_id(): void
    {
        // Pesanan lama dibuat tanpa login (user_id IS NULL)
        $legacyOrder = Order::create([
            'user_id' => null,
            'order_code' => 'ORD-LEGACY-UNVERIFIED',
            'customer_name' => 'Pelanggan Tamu',
            'customer_phone' => '0899999999',
            'customer_email' => 'tamu@example.com',
            'total_amount' => 75000,
            'status' => 'paid',
            'payment_method' => 'manual_transfer',
        ]);

        // Pengguna mendaftar dengan email tamu@example.com tetapi belum melakukan verifikasi email
        $unverifiedUser = User::create([
            'name' => 'Akun Belum Verifikasi',
            'email' => 'tamu@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'email_verified_at' => null,
        ]);

        // Akses profil -> pesanan TIDAK boleh terhubung dan TIDAK boleh tampil
        $response = $this->actingAs($unverifiedUser)->get(route('customer.profile'));

        $response->assertStatus(200);
        $response->assertDontSee('ORD-LEGACY-UNVERIFIED');
        $this->assertNull($legacyOrder->fresh()->user_id);

        // Akses invoice langsung -> harus ditolak 403 Forbidden
        $invoiceResponse = $this->actingAs($unverifiedUser)->get(route('customer.orders.invoice', $legacyOrder->id));
        $invoiceResponse->assertStatus(403);
        $this->assertNull($legacyOrder->fresh()->user_id);
    }

    public function test_verified_customer_can_safely_claim_legacy_orders_without_user_id(): void
    {
        // Pesanan lama dibuat tanpa login (user_id IS NULL)
        $legacyOrder = Order::create([
            'user_id' => null,
            'order_code' => 'ORD-LEGACY-VERIFIED',
            'customer_name' => 'Pelanggan Terverifikasi',
            'customer_phone' => '0899999999',
            'customer_email' => 'verified@example.com',
            'total_amount' => 85000,
            'status' => 'paid',
            'payment_method' => 'manual_transfer',
        ]);

        // Pelanggan dengan email terverifikasi
        $verifiedUser = User::create([
            'name' => 'Pelanggan Sah',
            'email' => 'verified@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
        $verifiedUser->markEmailAsVerified();

        // Buka halaman profil
        $response = $this->actingAs($verifiedUser)->get(route('customer.profile'));

        $response->assertStatus(200);
        $response->assertSee('ORD-LEGACY-VERIFIED');

        // Pastikan pesanan lama sekarang terhubung ke user_id pemilik yang telah diverifikasi
        $this->assertEquals($verifiedUser->id, $legacyOrder->fresh()->user_id);

        // Akses invoice juga berhasil diakses
        $invoiceResponse = $this->actingAs($verifiedUser)->get(route('customer.orders.invoice', $legacyOrder->id));
        $invoiceResponse->assertStatus(200);
        $invoiceResponse->assertSee('ORD-LEGACY-VERIFIED');
    }

    public function test_attacker_cannot_view_another_users_invoice_via_email_collision(): void
    {
        $owner = User::create([
            'name' => 'Pemilik Asli',
            'email' => 'asli@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
        $owner->markEmailAsVerified();

        $order = Order::create([
            'user_id' => $owner->id,
            'order_code' => 'ORD-ASLI-INVOICE',
            'customer_name' => 'Pemilik Asli',
            'customer_phone' => '08123456789',
            'customer_email' => 'asli@example.com',
            'total_amount' => 125000,
            'status' => 'paid',
            'payment_method' => 'qris',
        ]);

        $attacker = User::create([
            'name' => 'Penyerang',
            'email' => 'attacker@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
        $attacker->markEmailAsVerified();

        // Penyerang mencoba akses invoice milik owner -> 403 Forbidden
        $response = $this->actingAs($attacker)->get(route('customer.orders.invoice', $order->id));
        $response->assertStatus(403);
    }
}

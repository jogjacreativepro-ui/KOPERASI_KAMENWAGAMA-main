<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class CustomerEmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_email_verification_notification_to_mail_log(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi.verif@example.com',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('customer.profile'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi.verif@example.com')->first();
        $this->assertNotNull($user);
        $this->assertFalse($user->hasVerifiedEmail());

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_unverified_customer_cannot_claim_legacy_orders(): void
    {
        $legacyOrder = Order::create([
            'user_id' => null,
            'order_code' => 'ORD-GUEST-UNVERIFIED',
            'customer_name' => 'Pelanggan Tamu',
            'customer_phone' => '0899999999',
            'customer_email' => 'tamu.verif@example.com',
            'total_amount' => 75000,
            'status' => 'paid',
            'payment_method' => 'manual_transfer',
        ]);

        $user = User::create([
            'name' => 'Pelanggan Tamu',
            'email' => 'tamu.verif@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $this->assertFalse($user->hasVerifiedEmail());

        $response = $this->actingAs($user)->get(route('customer.profile'));

        $response->assertStatus(200);
        $response->assertDontSee('ORD-GUEST-UNVERIFIED');
        $this->assertNull($legacyOrder->fresh()->user_id);

        // Akses invoice langsung juga ditolak 403
        $invoiceResponse = $this->actingAs($user)->get(route('customer.orders.invoice', $legacyOrder->id));
        $invoiceResponse->assertStatus(403);
    }

    public function test_customer_can_verify_email_via_signed_url_and_claims_legacy_orders(): void
    {
        $legacyOrder = Order::create([
            'user_id' => null,
            'order_code' => 'ORD-GUEST-VERIFIED-NOW',
            'customer_name' => 'Pelanggan Terverifikasi',
            'customer_phone' => '0899999999',
            'customer_email' => 'terverifikasi@example.com',
            'total_amount' => 150000,
            'status' => 'paid',
            'payment_method' => 'manual_transfer',
        ]);

        $user = User::create([
            'name' => 'Pelanggan Terverifikasi',
            'email' => 'terverifikasi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $this->assertFalse($user->hasVerifiedEmail());

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())]
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        $response->assertRedirect(route('customer.profile'));
        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        // Pesanan lama otomatis terhubung setelah email diverifikasi
        $this->assertEquals($user->id, $legacyOrder->fresh()->user_id);

        // Buka profil dan invoice sekarang sudah bisa diakses
        $profileResponse = $this->actingAs($user)->get(route('customer.profile'));
        $profileResponse->assertStatus(200);
        $profileResponse->assertSee('ORD-GUEST-VERIFIED-NOW');

        $invoiceResponse = $this->actingAs($user)->get(route('customer.orders.invoice', $legacyOrder->id));
        $invoiceResponse->assertStatus(200);
    }

    public function test_verification_fails_with_invalid_or_tampered_signature(): void
    {
        $user = User::create([
            'name' => 'User Biasa',
            'email' => 'biasa@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $tamperedUrl = route('verification.verify', [
            'id' => $user->id,
            'hash' => sha1($user->getEmailForVerification()),
            'signature' => 'tampered_invalid_signature',
        ]);

        $response = $this->actingAs($user)->get($tamperedUrl);

        $response->assertStatus(403);
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_customer_can_resend_verification_notification(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'User Kirim Ulang',
            'email' => 'kirimulang@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $response = $this->actingAs($user)->post(route('verification.send'));

        $response->assertRedirect();
        $response->assertSessionHas('verification_sent');

        Notification::assertSentTo($user, VerifyEmail::class);
    }
}

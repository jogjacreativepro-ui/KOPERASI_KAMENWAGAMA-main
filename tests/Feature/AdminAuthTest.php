<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('admin_login|127.0.0.1');
    }

    public function test_admin_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
        $response->assertSee('Login Admin');
    }

    public function test_admin_can_login_with_correct_password(): void
    {
        Config::set('admin.password', 'test-secret-password');
        Config::set('admin.password_hash', null);

        $response = $this->post(route('admin.login.submit'), [
            'password' => 'test-secret-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('is_admin', true);
    }

    public function test_admin_cannot_login_with_wrong_password(): void
    {
        Config::set('admin.password', 'test-secret-password');
        Config::set('admin.password_hash', null);

        $response = $this->post(route('admin.login.submit'), [
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertFalse(session('is_admin', false));
    }

    public function test_admin_can_login_with_password_hash(): void
    {
        Config::set('admin.password', null);
        Config::set('admin.password_hash', Hash::make('my-hashed-password'));

        $response = $this->post(route('admin.login.submit'), [
            'password' => 'my-hashed-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('is_admin', true);
    }

    public function test_admin_can_login_with_default_fallback_password(): void
    {
        Config::set('admin.password', null);
        Config::set('admin.password_hash', config('admin.password_hash'));

        $response = $this->post(route('admin.login.submit'), [
            'password' => 'onlyadmincangetin',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('is_admin', true);
    }

    public function test_admin_login_rate_limiting_after_5_attempts(): void
    {
        Config::set('admin.password', 'correct-password');
        Config::set('admin.password_hash', null);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.submit'), [
                'password' => 'wrong-password',
            ]);
        }

        // Percobaan ke-6 harus ditolak oleh rate limiter
        $response = $this->post(route('admin.login.submit'), [
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertTrue(session()->get('errors')->first('password') !== 'Password admin salah, coba lagi.');
    }

    public function test_admin_can_logout(): void
    {
        $response = $this->withSession(['is_admin' => true])
            ->post(route('admin.logout'));

        $response->assertRedirect(route('home'));
        $this->assertFalse(session('is_admin', false));
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }
}

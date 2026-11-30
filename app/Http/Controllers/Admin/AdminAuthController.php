<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('is_admin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required|string']);

        $throttleKey = Str::transliterate('admin_login|'.$request->ip());

        // Batasi percobaan login admin (maksimal 5 kali percobaan dalam 60 detik)
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'password' => "Terlalu banyak percobaan masuk admin. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $inputPassword = (string) $request->password;
        $hashConfig = config('admin.password_hash') ?: env('ADMIN_PASSWORD_HASH');
        $plainConfig = config('admin.password') ?: env('ADMIN_PASSWORD');

        if (is_string($hashConfig)) {
            $hashConfig = trim($hashConfig, "'\" ");
        }
        if (is_string($plainConfig)) {
            $plainConfig = trim($plainConfig, "'\" ");
        }

        $isValid = false;

        // 1. Verifikasi menggunakan Bcrypt/Argon2 hash jika tersedia
        if (! empty($hashConfig)) {
            $isValid = Hash::check($inputPassword, $hashConfig);
        }

        // 2. Fallback komparasi timing-safe (hash_equals) jika menggunakan plaintext
        if (! $isValid && ! empty($plainConfig)) {
            $isValid = hash_equals((string) $plainConfig, $inputPassword);
        }

        if ($isValid) {
            RateLimiter::clear($throttleKey);

            // Cegah Session Fixation
            $request->session()->regenerate();
            $request->session()->put('is_admin', true);

            return redirect()->route('admin.dashboard');
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors(['password' => 'Password admin salah, coba lagi.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CustomerProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        // Pesanan lama tanpa user_id HANYA boleh diklaim jika email akun telah terverifikasi kepemilikannya
        if ($user->hasVerifiedEmail() && ! empty($user->email)) {
            $normalizedEmail = strtolower(trim($user->email));
            Order::whereNull('user_id')
                ->where(function ($q) use ($normalizedEmail) {
                    $q->where('customer_email', $normalizedEmail)
                        ->orWhereRaw('LOWER(TRIM(customer_email)) = ?', [$normalizedEmail]);
                })
                ->update(['user_id' => $user->id]);
        }

        // Pelanggan hanya dapat melihat pesanan miliknya sendiri berdasarkan user_id
        $orders = Order::where('user_id', $user->id)
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('customer.profile', compact('user', 'orders'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
        ]);

        $newEmail = strtolower(trim($validated['email']));
        if ($user->email !== $newEmail) {
            $user->email_verified_at = null;
        }

        $user->name = trim($validated['name']);
        $user->email = $newEmail;
        $user->phone = ! empty($validated['phone']) ? trim($validated['phone']) : null;
        $user->address = ! empty($validated['address']) ? trim($validated['address']) : null;
        $user->save();

        return back()->with('success', 'Data profil dan alamat pengiriman berhasil disimpan.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('password_success', 'Kata sandi berhasil diperbarui.');
    }

    public function invoice(Order $order)
    {
        $user = Auth::user();

        // Pastikan hanya pemilik order atau admin yang bisa mengakses
        $isAdmin = session('is_admin') || ($user->role ?? null) === 'admin';

        $isOwner = ($order->user_id === $user->id);

        // Jika pesanan lama belum memiliki user_id (NULL), HANYA boleh diklaim jika email akun SUDAH terverifikasi
        if (! $isOwner
            && is_null($order->user_id)
            && $user->hasVerifiedEmail()
            && ! empty($order->customer_email)
            && strtolower(trim($order->customer_email)) === strtolower(trim($user->email))
        ) {
            $order->update(['user_id' => $user->id]);
            $isOwner = true;
        }

        if (! $isOwner && ! $isAdmin) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat invoice pesanan ini.');
        }

        $order->load(['items']);

        return view('customer.orders.invoice', compact('order', 'user'));
    }
}

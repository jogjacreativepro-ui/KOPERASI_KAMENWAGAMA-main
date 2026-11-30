<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    /**
     * Tampilkan pemberitahuan verifikasi email jika belum diverifikasi.
     */
    public function notice(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('customer.profile');
        }

        return redirect()->route('customer.profile')
            ->with('info', 'Silakan verifikasi alamat email Anda untuk dapat menyinkronkan riwayat pesanan lama.');
    }

    /**
     * Verifikasi alamat email pengguna via signed URL.
     */
    public function verify(Request $request, $id, $hash)
    {
        $user = $request->user();

        if (! hash_equals((string) $id, (string) $user->getKey())) {
            abort(403, 'Akses verifikasi email ditolak: ID pengguna tidak cocok.');
        }

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(403, 'Tautan verifikasi email tidak valid atau telah dimodifikasi.');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('customer.profile')
                ->with('info', 'Alamat email Anda sudah terverifikasi sebelumnya.');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));

            // Klaim otomatis pesanan lama tanpa user_id yang cocok dengan email terverifikasi ini
            $normalizedEmail = strtolower(trim($user->email));
            Order::whereNull('user_id')
                ->where(function ($q) use ($normalizedEmail) {
                    $q->where('customer_email', $normalizedEmail)
                        ->orWhereRaw('LOWER(TRIM(customer_email)) = ?', [$normalizedEmail]);
                })
                ->update(['user_id' => $user->id]);
        }

        return redirect()->route('customer.profile')
            ->with('success', 'Selamat! Email Anda berhasil diverifikasi. Pesanan lama yang sesuai kini telah terhubung ke akun Anda.');
    }

    /**
     * Kirim ulang notifikasi tautan verifikasi email ke log aplikasi.
     */
    public function send(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('customer.profile');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('verification_sent', 'Tautan verifikasi baru telah dibuat dan dicatat ke log email aplikasi (MAIL_MAILER=log).');
    }
}

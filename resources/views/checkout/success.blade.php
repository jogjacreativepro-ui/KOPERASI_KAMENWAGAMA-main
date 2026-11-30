@extends('layouts.app')

@section('title', 'Status Pesanan - Koperasi KAMENWAGAMA')

@section('content')
@php
    $isPaid = in_array($order->status, \App\Models\Order::successfulStatuses());
    $isOffline = in_array($order->payment_method, ['manual_transfer', 'cod']);
    $isClosed = in_array($order->status, ['failed', 'expired', 'cancelled', 'canceled']);
    // Pembayaran online yang belum dikonfirmasi webhook Xendit
    $awaitingGateway = !$isPaid && !$isOffline && !$isClosed;
    $canResume = $awaitingGateway && str_contains((string) $order->xendit_invoice_url, 'xendit.co');

    $statusLabels = [
        'pending' => 'Menunggu Pembayaran',
        'paid' => 'Lunas',
        'settled' => 'Lunas',
        'diproses' => 'Sedang Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'expired' => 'Kedaluwarsa',
        'failed' => 'Gagal',
        'cancelled' => 'Dibatalkan',
        'canceled' => 'Dibatalkan',
    ];
    $statusLabel = $statusLabels[$order->status] ?? ucfirst($order->status);

    if ($isPaid) {
        $tone = 'success';
        $title = 'Pembayaran Berhasil';
        $desc = 'Terima kasih, ' . e($order->customer_name) . '! Pembayaran pesananmu sudah kami terima dan akan segera diproses oleh admin koperasi.';
    } elseif ($isClosed) {
        $tone = 'failed';
        $title = 'Pembayaran Tidak Berhasil';
        $desc = 'Pesanan ini sudah ' . strtolower($statusLabel) . '. Silakan buat pesanan baru atau hubungi admin jika ada kendala.';
    } elseif ($isOffline) {
        $tone = 'success';
        $title = 'Pesanan Berhasil Dibuat';
        $desc = 'Terima kasih, ' . e($order->customer_name) . '! Selesaikan pembayaran sesuai petunjuk di bawah agar pesananmu bisa diproses.';
    } else {
        $tone = 'pending';
        $title = 'Menunggu Konfirmasi Pembayaran';
        $desc = 'Kami sedang menunggu konfirmasi pembayaran dari Xendit. Halaman ini akan diperbarui otomatis.';
    }

    // Progres pesanan: Dibuat -> Dibayar -> Diproses -> Selesai
    $stepIndex = match ($order->status) {
        'paid', 'settled' => 1,
        'diproses', 'dikirim' => 2,
        'selesai' => 3,
        default => 0,
    };
    $steps = ['Pesanan Dibuat', 'Dibayar', 'Diproses', 'Selesai'];
    $totalLabel = 'Rp' . number_format($order->total_amount, 0, ',', '.');
    $waUrl = whatsapp_url(null, "Halo Admin Koperasi KAMENWAGAMA, saya ingin menanyakan pesanan {$order->order_code} ({$totalLabel}).");
    $waProofUrl = whatsapp_url(null, "Halo Admin Koperasi KAMENWAGAMA, saya sudah melakukan pemesanan {$order->order_code} sebesar {$totalLabel}. Berikut bukti transfernya.");
@endphp

@include('partials.checkout-header', ['pageTitle' => 'Status Pesanan'])

<main class="order-result-wrap">
    <div class="order-result-card">
        <div class="order-result-hero tone-{{ $tone }}">
            <div class="order-result-icon">
                @if ($tone === 'success')
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                @elseif ($tone === 'failed')
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                @else
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15.5 14"></polyline></svg>
                @endif
            </div>
            <h2>{{ $title }}</h2>
            <p>{!! $desc !!}</p>
            <span class="order-status-pill status-{{ $order->status }}">{{ $statusLabel }}</span>

            @if ($awaitingGateway)
                <div class="order-checking" id="order-checking">
                    <span class="order-spinner"></span>
                    <span>Memeriksa status pembayaran&hellip;</span>
                </div>
            @endif
        </div>

        @unless ($isClosed)
            <ol class="order-steps">
                @foreach ($steps as $i => $step)
                    <li class="{{ $i < $stepIndex ? 'done' : ($i === $stepIndex ? 'current' : '') }}">
                        <span class="order-step-dot">{{ $i < $stepIndex ? '✓' : $i + 1 }}</span>
                        <span class="order-step-label">{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
        @endunless

        <div class="order-result-body">
            @if (!$isPaid && $order->payment_method === 'manual_transfer')
                <div class="order-instruction tone-warning">
                    <h4>Instruksi Transfer Bank Manual</h4>
                    <p>Transfer tepat sebesar <strong>{{ $totalLabel }}</strong> ke rekening berikut:</p>
                    <div class="order-bank">
                        <span>Bank Mandiri</span>
                        <strong>{{ setting('bank_mandiri_account') ?: '137-00-9876543-2' }}</strong>
                        <small>{{ setting('bank_mandiri_holder') ?: 'a.n Koperasi KAMENWAGAMA' }}</small>
                    </div>
                    @if ($waProofUrl !== '#')
                        <a href="{{ $waProofUrl }}" target="_blank" rel="noopener" class="order-btn order-btn-wa">
                            Kirim Bukti Transfer ke WhatsApp
                        </a>
                    @endif
                </div>
            @elseif (!$isPaid && $order->payment_method === 'cod')
                <div class="order-instruction tone-success">
                    <h4>Pengambilan Pesanan &amp; Pembayaran</h4>
                    <p>Ambil pesanan dan bayar tunai di kasir dengan menunjukkan kode pesanan:</p>
                    <div class="order-bank">
                        @if (setting('cod_location'))
                            <strong>{{ setting('cod_location') }}</strong>
                        @else
                            <strong>Markas Komando Batalyon 1 / Menwa UGM</strong>
                            <small>Bulaksumur, Yogyakarta (Senin - Sabtu: 08.00 - 17.00 WIB)</small>
                        @endif
                    </div>
                </div>
            @endif

            @include('checkout.partials.order-detail', ['order' => $order])

            <div class="order-actions">
                @if ($canResume)
                    <a href="{{ $order->xendit_invoice_url }}" class="order-btn order-btn-primary">Lanjutkan Pembayaran</a>
                @else
                    <a href="{{ route('produk.index') }}" class="order-btn order-btn-primary">Belanja Lagi</a>
                @endif
                <a href="{{ route('home') }}" class="order-btn order-btn-outline">Kembali ke Beranda</a>
                @if ($waUrl !== '#')
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="order-btn order-btn-ghost">Hubungi Admin</a>
                @endif
            </div>
        </div>
    </div>
</main>

@include('partials.footer')

@if ($awaitingGateway)
<script>
// Muat ulang tiap 5 detik sampai webhook Xendit mengubah status (maks. ~2 menit)
(function () {
    var url = new URL(window.location.href);
    var tries = parseInt(url.searchParams.get('cek') || '0', 10);
    if (tries >= 24) {
        var box = document.getElementById('order-checking');
        if (box) box.innerHTML = '<span>Status belum berubah. Muat ulang halaman ini nanti atau hubungi admin.</span>';
        return;
    }
    setTimeout(function () {
        url.searchParams.set('cek', tries + 1);
        window.location.replace(url.toString());
    }, 5000);
})();
</script>
@endif
@endsection

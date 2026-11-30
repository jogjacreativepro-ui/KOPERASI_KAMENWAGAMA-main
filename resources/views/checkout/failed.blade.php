@extends('layouts.app')

@section('title', 'Pembayaran Gagal - Koperasi KAMENWAGAMA')

@section('content')
@php
    // Invoice masih bisa dibayar selama order belum ditutup oleh webhook (expired/failed)
    $canRetry = $order->status === 'pending' && str_contains((string) $order->xendit_invoice_url, 'xendit.co');
    $waUrl = whatsapp_url(null, "Halo Admin Koperasi KAMENWAGAMA, saya mengalami kendala pembayaran untuk pesanan {$order->order_code}.");
@endphp

@include('partials.checkout-header', ['pageTitle' => 'Status Pesanan'])

<main class="order-result-wrap">
    <div class="order-result-card">
        <div class="order-result-hero tone-failed">
            <div class="order-result-icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </div>
            <h2>Pembayaran Belum Berhasil</h2>
            <p>
                Pembayaran untuk pesanan <strong>{{ $order->order_code }}</strong> belum selesai.
                @if ($canRetry)
                    Kamu masih bisa mencoba membayar lagi sebelum batas waktu invoice habis.
                @else
                    Silakan buat pesanan baru atau hubungi admin kalau ada kendala.
                @endif
            </p>
        </div>

        <div class="order-result-body">
            @include('checkout.partials.order-detail', ['order' => $order])

            <div class="order-actions">
                @if ($canRetry)
                    <a href="{{ $order->xendit_invoice_url }}" class="order-btn order-btn-primary">Coba Bayar Lagi</a>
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
@endsection

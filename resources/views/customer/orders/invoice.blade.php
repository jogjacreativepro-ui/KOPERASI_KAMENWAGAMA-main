@extends('layouts.app')

@section('title', 'Invoice #' . $order->order_code . ' - Koperasi KAMENWAGAMA')

@section('content')
@php
    $isPaid = in_array($order->status, \App\Models\Order::successfulStatuses());
    $isClosed = in_array($order->status, ['failed', 'expired', 'cancelled', 'canceled']);
    $isPending = $order->status === 'pending';
    $canPayXendit = $isPending && $order->xendit_invoice_url && str_contains((string)$order->xendit_invoice_url, 'xendit.co');

    $statusPaymentLabel = match($order->status) {
        'paid', 'settled' => 'LUNAS (TERBAYAR)',
        'diproses', 'dikirim', 'selesai' => 'LUNAS (TERBAYAR)',
        'pending' => 'MENUNGGU PEMBAYARAN',
        'cancelled', 'canceled' => 'DIBATALKAN',
        'failed' => 'PEMBAYARAN GAGAL',
        'expired' => 'KEDALUWARSA',
        default => strtoupper($order->status),
    };

    $statusDeliveryLabel = match($order->status) {
        'pending' => 'Menunggu Pembayaran',
        'paid' => 'Pembayaran Diterima (Disiapkan)',
        'diproses' => 'Sedang Dikemas / Diproses',
        'dikirim' => 'Dalam Pengiriman (Kurir)',
        'selesai' => 'Pesanan Telah Diterima',
        'cancelled', 'canceled' => 'Pesanan Dibatalkan',
        default => ucfirst($order->status),
    };

    $paymentMethodLabel = match($order->payment_method) {
        'qris' => 'QRIS (Semua E-Wallet / Mobile Banking)',
        'va' => 'Virtual Account Bank',
        'ewallet' => 'E-Wallet',
        'credit_card' => 'Kartu Kredit / Debit',
        'manual_transfer' => 'Transfer Bank Manual (Mandiri)',
        'cod' => 'Bayar di Tempat (COD / Kasir Koperasi)',
        default => strtoupper($order->payment_method ?? 'ONLINE'),
    };

    $totalLabel = 'Rp' . number_format($order->total_amount, 0, ',', '.');
    $waUrl = whatsapp_url(null, "Halo Admin Koperasi KAMENWAGAMA, saya ingin menanyakan invoice {$order->order_code} senilai {$totalLabel}.");
@endphp

{{-- Header Nav --}}
@include('partials.site-header', ['activeNav' => 'profile', 'showSearch' => false])

<main class="invoice-page-wrap">
    <div class="container-narrow">

        {{-- Top Bar Actions (Hidden on Print) --}}
        <div class="invoice-actions-bar no-print">
            <a href="{{ route('customer.profile') }}" class="btn-invoice-back">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Kembali ke Riwayat Pesanan</span>
            </a>
            <div class="action-buttons-group">
                <button type="button" onclick="window.print()" class="btn-invoice-print">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                    <span>Cetak Invoice</span>
                </button>
                @if($canPayXendit)
                    <a href="{{ $order->xendit_invoice_url }}" class="btn-invoice-pay" target="_blank">
                        <span>Bayar Sekarang (Xendit) &rarr;</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Invoice Paper Card --}}
        <div class="invoice-paper">
            {{-- Kop Surat / Header Perusahaan --}}
            <div class="inv-header">
                <div class="inv-brand-info">
                    <div class="inv-logo-wrap">
                        <img src="{{ site_logo_url() }}" alt="{{ site_brand_title() }}" class="inv-logo">
                    </div>
                    <div class="inv-company">
                        <h2 class="inv-co-name">{{ site_brand_title() }}</h2>
                        <p class="inv-co-sub">Keluarga Alumni Resimen Mahasiswa UGM</p>
                        <p class="inv-co-addr">Markas Komando Batalyon 1 / Menwa UGM, Bulaksumur, Sleman, D.I. Yogyakarta 55281</p>
                        <p class="inv-co-contact">WA: 0812-2222-3401 | Email: koperasi@kamenwagama.org</p>
                    </div>
                </div>

                <div class="inv-doc-title">
                    <h1 class="inv-title-text">INVOICE</h1>
                    <span class="inv-doc-number">#{{ $order->order_code }}</span>
                </div>
            </div>

            <div class="inv-divider-strong"></div>

            {{-- Metadata Grid: Order Info & Customer Info --}}
            <div class="inv-meta-grid">
                {{-- Info Pemesan & Pengiriman --}}
                <div class="inv-meta-col">
                    <span class="meta-heading">DITUJUKAN KEPADA:</span>
                    <strong class="cust-name">{{ $order->customer_name }}</strong>
                    <div class="cust-detail-line">
                        <span class="lbl">No. HP / WA:</span>
                        <span class="val">{{ $order->customer_phone }}</span>
                    </div>
                    @if($order->customer_email)
                        <div class="cust-detail-line">
                            <span class="lbl">Email:</span>
                            <span class="val">{{ $order->customer_email }}</span>
                        </div>
                    @endif
                    <div class="cust-address-box">
                        <span class="lbl">Alamat Pengiriman:</span>
                        <p class="val-address">{{ $order->customer_address ?: 'Pengambilan langsung di Markas Komando Menwa UGM' }}</p>
                    </div>
                    @if($order->customer_note)
                        <div class="cust-note-box">
                            <span class="lbl">Catatan Pesanan:</span>
                            <p class="val-note">"{{ $order->customer_note }}"</p>
                        </div>
                    @endif
                </div>

                {{-- Status & Transaksi --}}
                <div class="inv-meta-col text-right">
                    <span class="meta-heading">INFORMASI TRANSAKSI:</span>
                    <div class="tx-line">
                        <span class="tx-lbl">Tanggal Invoice:</span>
                        <span class="tx-val">{{ $order->created_at->format('d F Y') }}</span>
                    </div>
                    <div class="tx-line">
                        <span class="tx-lbl">Waktu Pemesanan:</span>
                        <span class="tx-val">{{ $order->created_at->format('H:i') }} WIB</span>
                    </div>
                    <div class="tx-line">
                        <span class="tx-lbl">Metode Pembayaran:</span>
                        <span class="tx-val">{{ $paymentMethodLabel }}</span>
                    </div>
                    <div class="tx-line mt-2">
                        <span class="tx-lbl">Status Pembayaran:</span>
                        <span class="inv-badge badge-{{ $order->status }}">
                            {{ $statusPaymentLabel }}
                        </span>
                    </div>
                    <div class="tx-line">
                        <span class="tx-lbl">Status Pengiriman:</span>
                        <span class="inv-badge delivery-badge status-{{ $order->status }}">
                            {{ $statusDeliveryLabel }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Tabel Rincian Produk --}}
            <div class="inv-items-table-wrap">
                <table class="inv-items-table">
                    <thead>
                        <tr>
                            <th class="col-num">No.</th>
                            <th class="col-desc">Deskripsi Produk / Layanan</th>
                            <th class="col-type">Kategori</th>
                            <th class="col-qty text-center">Jumlah</th>
                            <th class="col-price text-right">Harga Satuan</th>
                            <th class="col-subtotal text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->items as $idx => $item)
                            <tr>
                                <td class="col-num text-muted">{{ $idx + 1 }}</td>
                                <td class="col-desc">
                                    <strong class="item-name">{{ $item->item_name }}</strong>
                                </td>
                                <td class="col-type">
                                    <span class="item-tag {{ $item->item_type }}">{{ strtoupper($item->item_type) }}</span>
                                </td>
                                <td class="col-qty text-center">{{ $item->qty }}</td>
                                <td class="col-price text-right">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="col-subtotal text-right font-semibold">Rp{{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Tidak ada rincian item pada pesanan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Ringkasan Total Tagihan --}}
            <div class="inv-total-section">
                <div class="inv-notes-column">
                    <h4 class="notes-title">Keterangan &amp; Kebijakan:</h4>
                    <ul class="notes-list">
                        <li>Faktur ini merupakan bukti transaksi sah dari Koperasi Keluarga Alumni Resimen Mahasiswa UGM.</li>
                        <li>Barang yang sudah dibeli akan diproses dan dikirimkan sesuai dengan alamat pengiriman tercantum.</li>
                        <li>Untuk konfirmasi pembayaran atau kendala pengiriman, hubungi Layanan CS Koperasi via WhatsApp.</li>
                    </ul>
                </div>

                <div class="inv-amount-column">
                    <div class="total-row">
                        <span class="total-lbl">Subtotal Pesanan:</span>
                        <span class="total-val">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="total-row">
                        <span class="total-lbl">Ongkos Kirim:</span>
                        <span class="total-val text-green">Gratis / Sesuai Kurir</span>
                    </div>
                    <div class="total-divider"></div>
                    <div class="total-row grand-total-row">
                        <span class="grand-lbl">TOTAL PEMBAYARAN:</span>
                        <span class="grand-val">{{ $totalLabel }}</span>
                    </div>
                </div>
            </div>

            {{-- Tanda Tangan & Stempel Resmi --}}
            <div class="inv-signatures">
                <div class="sig-box">
                    <p class="sig-title">Penerima / Pembeli,</p>
                    <div class="sig-space"></div>
                    <p class="sig-name">{{ $order->customer_name }}</p>
                </div>
                <div class="sig-box text-right">
                    <p class="sig-title">Pengelola Koperasi KAMENWAGAMA,</p>
                    <div class="sig-stamp-space">
                        <span class="digital-stamp">TERVERIFIKASI DIGITAL</span>
                    </div>
                    <p class="sig-name">Pengurus Koperasi Alumni Menwa UGM</p>
                </div>
            </div>

            {{-- Footnote --}}
            <div class="inv-footer-note">
                <p>Terima kasih atas kepercayaan Anda bertransaksi bersama Koperasi KAMENWAGAMA.</p>
                <small>Dokumen dicetak secara otomatis pada {{ now()->format('d M Y, H:i') }} WIB.</small>
            </div>
        </div>

    </div>
</main>
@endsection

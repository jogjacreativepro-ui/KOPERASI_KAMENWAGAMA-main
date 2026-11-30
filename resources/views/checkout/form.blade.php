@extends('layouts.app')

@section('title', 'Checkout - Koperasi KAMENWAGAMA')

@section('content')

@php
    $checkoutItems = ($mode === 'cart') ? $items : collect([
        (object)[
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'price_label' => $product->price_label ?? null,
            'qty' => $qty ?? 1,
            'subtotal' => $product->price * ($qty ?? 1),
            'category' => $product->category,
            'image_path' => $product->image_path,
            'imageUrl' => $product->imageUrl(),
            'type' => $product->type,
        ]
    ]);

    // Tampilan total: pakai price_label jika 1 produk, qty=1, dan label tersedia
    $singleItem = $checkoutItems->count() === 1 ? $checkoutItems->first() : null;
    $displayTotal = ($singleItem
        && ($singleItem->qty ?? 1) == 1
        && !empty($singleItem->price_label))
        ? $singleItem->price_label
        : 'Rp' . number_format($total, 0, ',', '.');
@endphp

{{-- ═══════════════════ SHOPEE-STYLE CHECKOUT HEADER ═══════════════════ --}}
@include('partials.checkout-header', ['pageTitle' => 'Checkout'])

{{-- ═══════════════════ MAIN CHECKOUT CONTAINER ═══════════════════ --}}
<main class="shopee-checkout-wrap">
    <div class="container-wide">

        @if ($errors->any())
            <div class="shopee-alert-error">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="12" y1="16" x2="12.01" y2="16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('checkout.process') }}" method="POST" id="shopee-checkout-form">
            @csrf

            <input type="hidden" name="mode" value="{{ $mode === 'jasa' ? 'jasa' : $mode }}">

            @if ($mode !== 'cart')
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="qty" value="{{ $qty ?? 1 }}">
            @endif

            {{-- ═════ 1. SHOPEE ALAMAT PENGIRIMAN CARD ═════ --}}
            <div class="shopee-card shopee-address-card">
                {{-- Iconic Shopee multi-color stripe border at top --}}
                <div class="shopee-address-stripe"></div>

                <div class="shopee-card-inner">
                    <div class="shopee-card-header">
                        <div class="shopee-header-title">
                            <svg class="pin-icon" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z"/>
                            </svg>
                            <h2>Alamat Pengiriman &amp; Data Pemesan</h2>
                        </div>
                    </div>

                    <div class="shopee-form-grid">
                        <div class="shopee-field-group">
                            <label for="customer_name" class="shopee-label">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" placeholder="Masukkan nama lengkap penerima" required class="shopee-input">
                        </div>

                        <div class="shopee-field-group">
                            <label for="customer_phone" class="shopee-label">Nomor WhatsApp / Telepon <span class="req">*</span></label>
                            <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" placeholder="Contoh: 081234567890" required class="shopee-input">
                        </div>

                        <div class="shopee-field-group full-width">
                            <label for="customer_email" class="shopee-label">Alamat Email <span class="opt">(Opsional untuk notifikasi pembayaran)</span></label>
                            <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" placeholder="contoh: nama@domain.com" class="shopee-input">
                        </div>

                        @if ($mode !== 'jasa')
                            <div class="shopee-field-group full-width">
                                <label for="customer_address" class="shopee-label">Alamat Lengkap Pengiriman <span class="req">*</span></label>
                                <textarea id="customer_address" name="customer_address" rows="3" placeholder="Nama Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten, Kode Pos" class="shopee-textarea" required>{{ old('customer_address', auth()->user()?->address) }}</textarea>
                            </div>
                        @else
                            <div class="shopee-field-group full-width">
                                <label for="customer_address" class="shopee-label">Catatan Tambahan / Alamat Pelaksanaan <span class="opt">(Opsional)</span></label>
                                <textarea id="customer_address" name="customer_address" rows="2" placeholder="Tuliskan catatan khusus atau lokasi pelaksanaan layanan bila diperlukan" class="shopee-textarea">{{ old('customer_address') }}</textarea>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ═════ 2. SHOPEE PRODUK DIPESAN CARD ═════ --}}
            <div class="shopee-card shopee-products-card">
                <div class="shopee-products-table-head">
                    <span class="col-head-product">Barang Dipesan</span>
                    <span class="col-head-price">Harga Satuan</span>
                    <span class="col-head-qty">Jumlah</span>
                    <span class="col-head-subtotal">Subtotal Barang</span>
                </div>

                <div class="shopee-products-list">
                    @foreach ($checkoutItems as $item)
                        <div class="shopee-product-row">
                            <div class="shopee-prod-main">
                                <div class="shopee-prod-thumb">
                                    @if(is_object($item) && method_exists($item, 'imageUrl'))
                                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}">
                                    @elseif(isset($item->image_path))
                                        <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}">
                                    @endif
                                </div>
                                <div class="shopee-prod-info">
                                    <span class="shopee-prod-badge">{{ $item->category->name ?? 'Koperasi' }}</span>
                                    <div class="shopee-prod-name">{{ $item->name }}</div>
                                </div>
                            </div>

                            <div class="shopee-prod-price">
                                @if(!empty($item->price_label))
                                    {{ $item->price_label }}
                                @else
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                @endif
                            </div>

                            <div class="shopee-prod-qty">
                                {{ $item->qty }}
                            </div>

                            <div class="shopee-prod-subtotal">
                                @if(!empty($item->price_label) && ($item->qty ?? 1) == 1)
                                    {{ $item->price_label }}
                                @else
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Shopee Delivery & Note section --}}
                <div class="shopee-delivery-section">
                    <div class="shopee-note-col">
                        <label class="shopee-note-label">Pesan untuk Penjual:</label>
                        <input type="text" name="customer_note" value="{{ old('customer_note') }}" placeholder="Silakan tinggalkan pesan / catatan khusus jika ada..." class="shopee-note-input">
                    </div>
                    <div class="shopee-shipping-col">
                        <div class="shopee-shipping-badge">
                            <span class="ship-tag">Opsi Pengiriman:</span>
                            <span class="ship-name">{{ setting('shipping_name') ?: 'Reguler (Standar Koperasi)' }}</span>
                        </div>
                        <span class="ship-price">{{ setting('shipping_cost') ?: 'Rp0 (Gratis)' }}</span>
                    </div>
                </div>

                <div class="shopee-subtotal-bar">
                    <span>Total Pesanan ({{ $checkoutItems->sum('qty') }} Barang):</span>
                    <strong class="shopee-subtotal-highlight">{{ $displayTotal }}</strong>
                </div>
            </div>

            {{-- ═════ 3. SHOPEE METODE PEMBAYARAN CARD ═════ --}}
            <div class="shopee-card shopee-payment-card">
                <div class="shopee-card-inner">
                    <div class="shopee-payment-head">
                        <div class="shopee-payment-head-left">
                            <h3>Metode Pembayaran</h3>
                            <span class="shopee-payment-head-sub">Pilih salah satu metode pembayaran di bawah ini:</span>
                        </div>
                        <div class="shopee-gateway-pill" id="gateway-badge-container">
                            <span class="pill-dot">●</span>
                            <span class="shopee-payment-badge-active" id="selected-gateway-badge">Online Payment Gateway (Xendit)</span>
                        </div>
                    </div>

                    {{-- Form hidden inputs for selected payment method & sub-channel --}}
                    <input type="hidden" name="payment_method" id="input-payment-method" value="qris">
                    <input type="hidden" name="payment_channel" id="input-payment-channel" value="qris">

                    {{-- Payment Options Grid --}}
                    <div class="shopee-payment-options-grid">

                        {{-- Option 1: QRIS --}}
                        <div class="shopee-pay-tile active" 
                             data-method="qris" 
                             data-channel="qris" 
                             data-badge="Online Payment Gateway (Xendit)"
                             data-title="QRIS (Semua Bank &amp; E-Wallet)">
                            <div class="pay-tile-check">
                                <span class="check-icon">✓</span>
                            </div>
                            <div class="pay-tile-icon qris-bg">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                                    <path d="M14 14h3v3h-3zM18 14h3v7h-7v-3h4v-4z"></path>
                                </svg>
                            </div>
                            <div class="pay-tile-body">
                                <div class="pay-tile-top">
                                    <strong class="pay-tile-title">QRIS Instant</strong>
                                </div>
                                <span class="pay-tile-sub">BCA, Mandiri, BRImo, GoPay, OVO, ShopeePay, DANA</span>
                            </div>
                            <div class="pay-tile-logos">
                                <span class="mini-logo">QRIS</span>
                                <span class="mini-logo">GoPay</span>
                                <span class="mini-logo">OVO</span>
                                <span class="mini-logo">DANA</span>
                            </div>
                        </div>

                        {{-- Option 2: Virtual Account --}}
                        <div class="shopee-pay-tile" 
                             data-method="va" 
                             data-channel="bca_va" 
                             data-badge="Virtual Account (Xendit)"
                             data-title="Transfer Virtual Account (VA)">
                            <div class="pay-tile-check">
                                <span class="check-icon">✓</span>
                            </div>
                            <div class="pay-tile-icon va-bg">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 21h18M3 10h18M5 10v11M9 10v11M15 10v11M19 10v11M12 3l9 7H3l9-7z"></path>
                                </svg>
                            </div>
                            <div class="pay-tile-body">
                                <div class="pay-tile-top">
                                    <strong class="pay-tile-title">Transfer Bank (Virtual Account)</strong>
                                </div>
                                <span class="pay-tile-sub">BCA, Mandiri, BRI, BNI, Permata, BSI Virtual Account</span>
                            </div>
                            <div class="pay-tile-logos">
                                <span class="mini-logo bca">BCA</span>
                                <span class="mini-logo mandiri">Mandiri</span>
                                <span class="mini-logo bri">BRI</span>
                                <span class="mini-logo bni">BNI</span>
                            </div>
                        </div>

                        {{-- Option 3: E-Wallet --}}
                        <div class="shopee-pay-tile" 
                             data-method="ewallet" 
                             data-channel="shopeepay" 
                             data-badge="E-Wallet (Xendit)"
                             data-title="E-Wallet Langsung">
                            <div class="pay-tile-check">
                                <span class="check-icon">✓</span>
                            </div>
                            <div class="pay-tile-icon ewallet-bg">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                    <path d="M2 10h20"></path>
                                    <circle cx="16" cy="14" r="1.5" fill="currentColor"></circle>
                                </svg>
                            </div>
                            <div class="pay-tile-body">
                                <div class="pay-tile-top">
                                    <strong class="pay-tile-title">E-Wallet (ShopeePay, OVO, DANA)</strong>
                                </div>
                                <span class="pay-tile-sub">Buka langsung aplikasi dompet digital pilihan Anda</span>
                            </div>
                            <div class="pay-tile-logos">
                                <span class="mini-logo shopee">ShopeePay</span>
                                <span class="mini-logo ovo">OVO</span>
                                <span class="mini-logo dana">DANA</span>
                            </div>
                        </div>

                        {{-- Option 4: Kartu Kredit / Debit --}}
                        <div class="shopee-pay-tile" 
                             data-method="credit_card" 
                             data-channel="credit_card" 
                             data-badge="Kartu Kredit/Debit (Xendit)"
                             data-title="Kartu Kredit / Debit Online">
                            <div class="pay-tile-check">
                                <span class="check-icon">✓</span>
                            </div>
                            <div class="pay-tile-icon card-bg">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                    <line x1="2" y1="10" x2="22" y2="10"></line>
                                </svg>
                            </div>
                            <div class="pay-tile-body">
                                <div class="pay-tile-top">
                                    <strong class="pay-tile-title">Kartu Kredit / Debit Online</strong>
                                </div>
                                <span class="pay-tile-sub">Visa, Mastercard, JCB dengan keamanan enkripsi 256-bit</span>
                            </div>
                            <div class="pay-tile-logos">
                                <span class="mini-logo visa">VISA</span>
                                <span class="mini-logo mc">Mastercard</span>
                                <span class="mini-logo jcb">JCB</span>
                            </div>
                        </div>

                        {{-- Option 5: Bayar Tunai di Kantor Koperasi --}}
                        <div class="shopee-pay-tile" 
                             data-method="cod" 
                             data-channel="cash_office" 
                             data-badge="Bayar Tunai di Kantor Koperasi"
                             data-title="Bayar Tunai di Kantor Koperasi">
                            <div class="pay-tile-check">
                                <span class="check-icon">✓</span>
                            </div>
                            <div class="pay-tile-icon cash-bg">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M16 8h-6a2 2 0 100 4h4a2 2 0 110 4H8m4-10v2m0 8v2"></path>
                                </svg>
                            </div>
                            <div class="pay-tile-body">
                                <div class="pay-tile-top">
                                    <strong class="pay-tile-title">Bayar Tunai di Kantor Koperasi (COD)</strong>
                                </div>
                                <span class="pay-tile-sub">Bayar tunai di Kasir Markas Komando Menwa UGM saat ambil barang</span>
                            </div>
                            <div class="pay-tile-logos">
                                <span class="mini-logo cod">💵 Tunai</span>
                            </div>
                        </div>

                    </div>

                    {{-- Dynamic Sub-Selection & Instruction Panel --}}
                    <div class="shopee-pay-detail-card" id="shopee-pay-detail-card">
                        <div class="detail-card-head">
                            <span class="detail-icon" id="detail-icon">📱</span>
                            <strong id="detail-title">Petunjuk Pembayaran QRIS</strong>
                        </div>
                        <div class="detail-card-body" id="detail-body">
                            <p id="detail-desc">Kode QRIS Dinamis akan otomatis dibuat setelah Anda mengklik <strong>"Buat Pesanan"</strong>. Cukup buka aplikasi mobile banking (BCA, Mandiri, BRImo, BNI) atau dompet digital (GoPay, OVO, DANA, ShopeePay) dan scan kodenya untuk menyelesaikan pembayaran instan.</p>
                            <div id="subchannel-chips-container" class="subchannel-chips-container" style="display:none;"></div>
                        </div>
                        <div class="detail-card-footer">
                            <span class="security-lock">🔒</span>
                            <span id="detail-security-text">Didukung oleh Xendit Payment Gateway &bull; Terdaftar &amp; Diawasi Bank Indonesia &bull; Enkripsi SSL 256-bit</span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ═════ 4. SHOPEE RINCIAN PEMBAYARAN & CHECKOUT ACTION ═════ --}}
            <div class="shopee-card shopee-checkout-summary-card">
                <div class="shopee-summary-inner">
                    <div class="shopee-calc-grid">
                        <div class="calc-label">Subtotal untuk Barang:</div>
                        <div class="calc-val">{{ $displayTotal }}</div>

                        <div class="calc-label">Total Ongkos Kirim:</div>
                        <div class="calc-val">{{ setting('shipping_cost') ?: 'Rp0' }}</div>

                        <div class="calc-label total-label">Total Pembayaran:</div>
                        <div class="calc-val total-val">{{ $displayTotal }}</div>
                    </div>

                    <div class="shopee-action-row">
                        <div class="shopee-terms-text">
                            Dengan mengklik "Buat Pesanan", Anda menyetujui <strong>Syarat &amp; Ketentuan</strong> serta Kebijakan Privasi Koperasi KAMENWAGAMA.
                        </div>

                        <div class="shopee-btn-wrap">
                            <a href="{{ route('cart.view') }}" class="shopee-btn-back">
                                &larr; Kembali ke Keranjang
                            </a>
                            <button type="submit" class="shopee-btn-order" id="btn-submit-order">
                                <span>Buat Pesanan &rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </form>

    </div>
</main>

{{-- ═══════════════════ FOOTER ═══════════════════ --}}
@include('partials.footer')

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tiles = document.querySelectorAll('.shopee-pay-tile');
    const inputMethod = document.getElementById('input-payment-method');
    const inputChannel = document.getElementById('input-payment-channel');
    const gatewayBadge = document.getElementById('selected-gateway-badge');
    const detailIcon = document.getElementById('detail-icon');
    const detailTitle = document.getElementById('detail-title');
    const detailDesc = document.getElementById('detail-desc');
    const subchannelBox = document.getElementById('subchannel-chips-container');
    const securityText = document.getElementById('detail-security-text');

    const paymentConfig = {
        qris: {
            icon: '📱',
            title: 'Petunjuk Pembayaran QRIS Instant',
            desc: 'Kode QRIS Dinamis akan otomatis dibuat setelah Anda mengklik <strong>"Buat Pesanan"</strong>. Cukup buka aplikasi mobile banking (BCA, Mandiri, BRImo, BNI) atau dompet digital (GoPay, OVO, DANA, ShopeePay) dan scan kodenya untuk menyelesaikan pembayaran instan tanpa perlu konfirmasi manual.',
            security: 'Didukung oleh Xendit Payment Gateway &bull; Terdaftar &amp; Diawasi Bank Indonesia &bull; Enkripsi SSL 256-bit',
            channels: []
        },
        va: {
            icon: '🏦',
            title: 'Pilih Bank Virtual Account (VA)',
            desc: 'Pilih bank Anda untuk mendapatkan nomor rekening Virtual Account otomatis. Pembayaran dapat dilakukan via ATM, Internet Banking, atau Mobile Banking 24 jam nonstop.',
            security: 'Virtual Account Resmi via Xendit &bull; Verifikasi Otomatis dalam 1 Menit',
            channels: [
                { id: 'bca_va', label: 'BCA Virtual Account', icon: 'BCA' },
                { id: 'mandiri_va', label: 'Mandiri Virtual Account', icon: 'MANDIRI' },
                { id: 'bri_va', label: 'BRI Virtual Account', icon: 'BRI' },
                { id: 'bni_va', label: 'BNI Virtual Account', icon: 'BNI' },
                { id: 'permata_va', label: 'Permata Virtual Account', icon: 'PERMATA' },
                { id: 'bsi_va', label: 'BSI Virtual Account', icon: 'BSI' }
            ]
        },
        ewallet: {
            icon: '👛',
            title: 'Pilih Dompet Digital (E-Wallet)',
            desc: 'Pilih dompet digital yang Anda gunakan. Setelah mengklik "Buat Pesanan", aplikasi akan otomatis terbuka atau menampilkan QR untuk otorisasi pembayaran instan.',
            security: 'Transaksi E-Wallet Aman &amp; Terverifikasi via Xendit',
            channels: [
                { id: 'shopeepay', label: 'ShopeePay', icon: 'ShopeePay' },
                { id: 'ovo', label: 'OVO', icon: 'OVO' },
                { id: 'dana', label: 'DANA', icon: 'DANA' },
                { id: 'linkaja', label: 'LinkAja', icon: 'LinkAja' },
                { id: 'astrapay', label: 'AstraPay', icon: 'AstraPay' }
            ]
        },
        credit_card: {
            icon: '💳',
            title: 'Pembayaran Kartu Kredit & Debit Online',
            desc: 'Mendukung semua kartu debit dan kredit berlogo <strong>Visa, Mastercard, dan JCB</strong>. Anda akan diarahkan ke halaman pembayaran aman terenkripsi 256-bit dengan proteksi 3D Secure OTP dari bank Anda.',
            security: 'PCI-DSS Level 1 Certified &bull; 3D Secure OTP Bank Verification',
            channels: []
        },
        cod: {
            icon: '🏢',
            title: 'Pengambilan & Pembayaran Tunai di Kantor Koperasi',
            desc: 'Pesanan Anda akan disiapkan di <strong>{{ addslashes(setting('cod_location') ?: 'Markas Komando Batalyon 1/Menwa UGM, Bulaksumur, Yogyakarta') }}</strong>. Silakan tunjukkan kode pesanan saat pengambilan dan lakukan pembayaran tunai di kasir.',
            security: 'Kasir Resmi Koperasi KAMENWAGAMA &bull; Pengambilan pada Jam Operasional',
            channels: []
        }
    };

    function renderSubchannels(method, selectedChannel) {
        const config = paymentConfig[method];
        if (!config || !config.channels || config.channels.length === 0) {
            subchannelBox.style.display = 'none';
            subchannelBox.innerHTML = '';
            return;
        }

        subchannelBox.style.display = 'flex';
        subchannelBox.innerHTML = '';

        config.channels.forEach((ch, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'subchannel-chip' + (ch.id === selectedChannel || (idx === 0 && !selectedChannel) ? ' active' : '');
            btn.innerHTML = `<span class="chip-badge">${ch.icon}</span><span class="chip-text">${ch.label}</span>`;
            
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                document.querySelectorAll('.subchannel-chip').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                inputChannel.value = ch.id;
            });

            subchannelBox.appendChild(btn);
        });

        // Set initial subchannel if none
        if (!selectedChannel && config.channels[0]) {
            inputChannel.value = config.channels[0].id;
        }
    }

    tiles.forEach(tile => {
        tile.addEventListener('click', function() {
            tiles.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const method = this.dataset.method;
            const channel = this.dataset.channel;
            const badge = this.dataset.badge;

            inputMethod.value = method;
            inputChannel.value = channel;
            gatewayBadge.textContent = badge;

            const config = paymentConfig[method];
            if (config) {
                detailIcon.textContent = config.icon;
                detailTitle.innerHTML = config.title;
                detailDesc.innerHTML = config.desc;
                securityText.innerHTML = config.security;
                renderSubchannels(method, channel);
            }
        });
    });

    // Form submission processing indicator
    document.getElementById('shopee-checkout-form')?.addEventListener('submit', function() {
        const btn = document.getElementById('btn-submit-order');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span>Memproses Pesanan...</span>';
        }
    });
});
</script>

@endsection
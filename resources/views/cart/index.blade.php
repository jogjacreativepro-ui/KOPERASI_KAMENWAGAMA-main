@extends('layouts.app')

@section('title', 'Keranjang Belanja - Koperasi KAMENWAGAMA')

@section('content')

@include('partials.site-header', ['activeNav' => 'cart', 'showSearch' => false])

{{-- ═══════════════════ CART SECTION ═══════════════════ --}}

{{-- ═══════════════════ CART SECTION ═══════════════════ --}}
<main class="cart-page-wrap">
    <div class="container-wide">

        {{-- Breadcrumb & Title --}}
        <div class="cart-page-header">
            <div class="cart-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="bc-sep">/</span>
                <span class="bc-current">Keranjang Belanja</span>
            </div>
            <h1 class="cart-page-title">Keranjang Belanja</h1>
        </div>

        @if(session('success'))
            <div class="cart-alert-success">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="cart-alert-error">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="12" y1="16" x2="12.01" y2="16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($items->isEmpty())
            {{-- ═════ EMPTY CART STATE ═════ --}}
            <div class="cart-empty-state">
                <div class="cart-empty-icon">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </div>
                <h2>Keranjang Belanja Anda Kosong</h2>
                <p>Belum ada barang yang dimasukkan ke dalam keranjang. Temukan berbagai barang pilihan dari Koperasi KAMENWAGAMA sekarang.</p>
                <div class="cart-empty-actions">
                    <a href="{{ route('home') }}#etalase-barang" class="btn-primary">
                        <span>Mulai Belanja &rarr;</span>
                    </a>
                </div>
            </div>
        @else
            {{-- ═════ CART CONTENT GRID ═════ --}}
            <div class="cart-grid">

                {{-- Left: Item List --}}
                <div class="cart-items-card">
                    <div class="cart-items-head">
                        <span class="col-product">Barang</span>
                        <span class="col-price">Harga</span>
                        <span class="col-qty">Jumlah</span>
                        <span class="col-subtotal">Subtotal</span>
                        <span class="col-action"></span>
                    </div>

                    <div class="cart-items-body">
                        @foreach($items as $item)
                        <div class="cart-item-row" id="cart-item-{{ $item->id }}">
                            
                            {{-- Product info --}}
                            <div class="cart-product-info">
                                <div class="cart-item-thumb">
                                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}">
                                </div>
                                <div class="cart-item-meta">
                                    <span class="cart-item-category">{{ $item->category->name ?? 'Barang' }}</span>
                                    <h3 class="cart-item-title">{{ $item->name }}</h3>
                                    <span class="cart-item-unit-mobile">Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            {{-- Price --}}
                            <div class="cart-item-price">
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                            </div>

                            {{-- Qty selector --}}
                            <div class="cart-item-qty">
                                <div class="qty-control">
                                    <button type="button" class="qty-btn qty-minus" onclick="changeQty({{ $item->id }}, -1)" aria-label="Kurangi jumlah">&minus;</button>
                                    <input type="number" 
                                           id="qty-input-{{ $item->id }}" 
                                           value="{{ $item->qty }}" 
                                           min="1" 
                                           max="999" 
                                           class="qty-field" 
                                           onchange="updateCartQty({{ $item->id }}, this.value)">
                                    <button type="button" class="qty-btn qty-plus" onclick="changeQty({{ $item->id }}, 1)" aria-label="Tambah jumlah">&plus;</button>
                                </div>
                            </div>

                            {{-- Subtotal --}}
                            <div class="cart-item-subtotal" id="subtotal-{{ $item->id }}">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>

                            {{-- Delete action --}}
                            <div class="cart-item-action">
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST" onsubmit="return confirm('Hapus {{ addslashes($item->name) }} dari keranjang?')">
                                    @csrf
                                    <button type="submit" class="cart-remove-btn" title="Hapus barang">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            <line x1="10" y1="11" x2="10" y2="17"></line>
                                            <line x1="14" y1="11" x2="14" y2="17"></line>
                                        </svg>
                                    </button>
                                </form>
                            </div>

                        </div>
                        @endforeach
                    </div>

                    <div class="cart-items-footer">
                        <a href="{{ route('home') }}#etalase-barang" class="btn-back-catalog">
                            &larr; Lanjut Berbelanja
                        </a>
                    </div>
                </div>

                {{-- Right: Order Summary --}}
                <div class="cart-summary-col">
                    <div class="cart-summary-card">
                        <h3 class="summary-title">Ringkasan Belanja</h3>
                        
                        <div class="summary-row">
                            <span class="summary-label">Total Barang</span>
                            <span class="summary-val" id="summary-qty">{{ array_sum(session('cart', [])) }} barang</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Total Harga</span>
                            <span class="summary-val" id="summary-subtotal">Rp{{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="summary-row total-row">
                            <span class="summary-total-label">Total Pembayaran</span>
                            <span class="summary-total-val" id="summary-total">Rp{{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('checkout.cart') }}" class="btn-checkout-primary">
                            <span>Lanjut ke Checkout &rarr;</span>
                        </a>

                        @guest
                            <div class="cart-guest-note" style="margin-top: 10px; font-size: 12px; color: var(--ink-muted); text-align: center; display: flex; align-items: center; justify-content: center; gap: 5px;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                <span>Masuk/Daftar akun diperlukan saat checkout</span>
                            </div>
                        @endguest

                        <div class="summary-assurance">
                            <div class="assurance-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <span>Transaksi Aman &amp; Terpercaya</span>
                            </div>
                            <div class="assurance-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="1" y="4" width="22" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/><line x1="1" y1="10" x2="23" y2="10" stroke="currentColor" stroke-width="1.8"/></svg>
                                <span>Mendukung Berbagai Metode Pembayaran</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        @endif

    </div>
</main>

{{-- ═══════════════════ FOOTER ═══════════════════ --}}
@include('partials.footer')

{{-- ═══════════════════ SCRIPT ═══════════════════ --}}
<script>
function toggleMobileNav() {
    document.getElementById('main-nav')?.classList.toggle('open');
    document.getElementById('hdr-hamburger')?.classList.toggle('open');
}

function changeQty(productId, delta) {
    const input = document.getElementById('qty-input-' + productId);
    if (!input) return;
    let current = parseInt(input.value) || 1;
    let newVal = Math.max(1, current + delta);
    if (newVal !== current) {
        input.value = newVal;
        updateCartQty(productId, newVal);
    }
}

function updateCartQty(productId, qty) {
    qty = Math.max(1, parseInt(qty) || 1);
    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    const formData = new FormData();
    formData.append('qty', qty);

    fetch('{{ url("/cart/update") }}/' + productId, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
        },
        body: formData,
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Reload page to re-calculate subtotals accurately from backend
            window.location.reload();
        }
    })
    .catch(err => {
        console.error('Gagal memperbarui keranjang:', err);
    });
}
</script>

@endsection

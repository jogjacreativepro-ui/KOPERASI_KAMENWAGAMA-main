@extends('layouts.app')

@section('title', 'Etalase Barang - Koperasi Keluarga Alumni Menwa UGM')

@section('content')

@include('partials.site-header', [
    'activeNav' => 'produk',
    'showSearch' => true,
    'searchAction' => route('produk.index'),
    'searchPlaceholder' => 'Cari barang…',
])

{{-- ═══════════════════ CATALOG HEADER ═══════════════════ --}}
<section class="catalog-header">
    <div class="container-wide catalog-header-inner">
        <span class="catalog-eyebrow">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><rect x="2" y="7" width="20" height="14" rx="2" stroke="currentColor" stroke-width="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" stroke="currentColor" stroke-width="2"/></svg>
            Katalog Resmi KAM UGM
        </span>
        <h1 class="catalog-title">Etalase Barang</h1>
        <p class="catalog-subtitle">Temukan berbagai perlengkapan dan merchandise KAM UGM.</p>
    </div>
</section>

{{-- ═══════════════════ TOOLBAR / FILTERS ═══════════════════ --}}
<div class="catalog-toolbar">
    <div class="container-wide">
        <div class="catalog-toolbar-inner">

            {{-- Category Filter Chips --}}
            <div class="catalog-filter-chips">
                <a href="{{ route('produk.index', array_filter(['search' => request('search'), 'sort' => request('sort')])) }}"
                   class="catalog-chip {{ empty($catSlug) ? 'active' : '' }}">
                    Semua Barang
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('produk.index', array_filter(['category' => $cat->slug, 'search' => request('search'), 'sort' => request('sort')])) }}"
                   class="catalog-chip {{ $catSlug === $cat->slug ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
                @endforeach
            </div>

            {{-- Search & Sort Box --}}
            <form action="{{ route('produk.index') }}" method="GET" class="catalog-search-sort" id="catalog-filter-form">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <div class="catalog-search-box">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="2"/><path d="M16 16L21 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang…" autocomplete="off">
                </div>

                <select name="sort" class="catalog-sort-select" onchange="document.getElementById('catalog-filter-form').submit()">
                    <option value="urutan" {{ $sort === 'urutan' ? 'selected' : '' }}>Urutan Pilihan</option>
                    <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="terlaris" {{ $sort === 'terlaris' ? 'selected' : '' }}>Terlaris</option>
                    <option value="populer" {{ $sort === 'populer' ? 'selected' : '' }}>Paling Banyak Dilihat</option>
                    <option value="termurah" {{ $sort === 'termurah' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                    <option value="termahal" {{ $sort === 'termahal' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                </select>
            </form>

        </div>
    </div>
</div>

{{-- ═══════════════════ MAIN CONTENT ═══════════════════ --}}
<section class="section-wrap" style="padding-top: 0; min-height: 480px;">
    <div class="container-wide">

        {{-- Search / Filter Result Indicator --}}
        @if(request('search') || request('category'))
        <div class="search-bar-result" style="margin-bottom: 24px;">
            <div>
                <span>Menampilkan <strong>{{ $barang->total() }}</strong> barang
                    @if(request('search'))
                        untuk pencarian "<strong>{{ request('search') }}</strong>"
                    @endif
                    @if($filterCategory)
                        dalam kategori "<strong>{{ $filterCategory->name }}</strong>"
                    @endif
                </span>
            </div>
            <a href="{{ route('produk.index') }}" class="search-clear-btn">✕ Reset Filter</a>
        </div>
        @else
        <div style="margin-bottom: 20px; font-size: 13.5px; color: var(--ink-muted);">
            Menampilkan <strong>{{ $barang->total() }}</strong> barang resmi KAM UGM
        </div>
        @endif

        {{-- Product Grid --}}
        @if($barang->count() > 0)
        <div class="product-grid-new">
            @foreach($barang as $item)
            <div class="pcard">
                <a href="{{ route('produk.show', $item->slug ?? $item->id) }}" class="pcard-link-wrap" title="Lihat {{ $item->name }}">
                    <div class="pcard-img">
                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}">
                        @if($item->badge)
                        <span class="pcard-badge {{ strtolower($item->badge) === 'terlaris' ? 'badge-gold' : 'badge-green' }}">{{ $item->badge }}</span>
                        @endif
                    </div>
                </a>
                <div class="pcard-body">
                    <span class="pcard-type {{ $item->type }}">{{ $item->category->name ?? ucfirst($item->type) }}</span>
                    <a href="{{ route('produk.show', $item->slug ?? $item->id) }}" class="pcard-name-link" title="{{ $item->name }}">
                        <div class="pcard-name">{{ $item->name }}</div>
                    </a>
                    @if(!empty($item->price_label))
                    <div class="pcard-price">{{ $item->price_label }}</div>
                    @endif
                    <div class="pcard-actions">
                        <form action="{{ route('cart.add', $item->id) }}" method="POST" class="add-to-cart-form">
                            @csrf
                            <button type="submit" class="pcard-cart-btn" aria-label="Tambah ke keranjang">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M3 4H5L7.2 15.2C7.4 16.2 8.3 17 9.3 17H17.5C18.4 17 19.2 16.4 19.5 15.5L21 9H6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9.5" cy="20" r="1.2" fill="currentColor"/><circle cx="17.5" cy="20" r="1.2" fill="currentColor"/></svg>
                            </button>
                        </form>
                        <a href="{{ route('checkout.barang', $item->id) }}" class="pcard-btn">Beli Sekarang</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($barang->hasPages())
        <div class="pagination-row" style="margin-top: 40px;">
            @for($i = 1; $i <= $barang->lastPage(); $i++)
                <a href="{{ $barang->url($i) }}" class="pgn-btn {{ $barang->currentPage() == $i ? 'active' : '' }}">{{ $i }}</a>
            @endfor
        </div>
        @endif

        @else
        {{-- Empty State --}}
        <div class="catalog-empty">
            <div class="catalog-empty-icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="2"/><path d="M16 16L21 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </div>
            <h3>Tidak Ada Barang Ditemukan</h3>
            <p>Maaf, tidak ada barang yang cocok dengan kriteria pencarian atau filter yang Anda pilih.</p>
            <a href="{{ route('produk.index') }}" class="btn-outline-green">Lihat Semua Barang</a>
        </div>
        @endif

    </div>
</section>

{{-- ═══════════════════ FOOTER ═══════════════════ --}}
@include('partials.footer')

{{-- ═══════════════════ JAVASCRIPT ═══════════════════ --}}
<script>
// Sticky header shadow
window.addEventListener('scroll', function() {
    document.getElementById('site-header').classList.toggle('scrolled', window.scrollY > 10);
});

// Mobile nav toggle
function toggleMobileNav() {
    document.getElementById('main-nav').classList.toggle('open');
    document.getElementById('hdr-hamburger').classList.toggle('open');
}

// Add to cart AJAX
document.querySelectorAll('.add-to-cart-form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = form.querySelector('.pcard-cart-btn');
        btn.disabled = true;
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: new FormData(form),
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                var badge = document.querySelector('.cart-badge');
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'cart-badge';
                    document.querySelector('.hdr-cart').appendChild(badge);
                }
                badge.textContent = data.cart_count;
                btn.classList.add('added');
                setTimeout(() => btn.classList.remove('added'), 1200);
            }
        })
        .finally(() => { btn.disabled = false; });
    });
});

// Make entire product card clickable
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.pcard').forEach(function(card) {
        card.addEventListener('click', function(e) {
            if (e.target.closest('button') || e.target.closest('form') || e.target.closest('a:not(.pcard-link-wrap):not(.pcard-name-link)')) {
                return;
            }
            const link = card.querySelector('a.pcard-link-wrap, a.pcard-name-link');
            if (link && link.href) {
                window.location.href = link.href;
            }
        });
    });
});
</script>

@endsection

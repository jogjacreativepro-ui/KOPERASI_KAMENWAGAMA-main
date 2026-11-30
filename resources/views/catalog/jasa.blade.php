@extends('layouts.app')

@section('title', 'Etalase Jasa - Koperasi Keluarga Alumni Menwa UGM')

@section('content')

@include('partials.site-header', [
    'activeNav' => 'jasa',
    'showSearch' => true,
    'searchAction' => route('jasa.index'),
    'searchPlaceholder' => 'Cari layanan jasa…',
])

{{-- ═══════════════════ CATALOG HEADER ═══════════════════ --}}

{{-- ═══════════════════ CATALOG HEADER ═══════════════════ --}}
<section class="catalog-header">
    <div class="container-wide catalog-header-inner">
        <span class="catalog-eyebrow">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M14 2v6h6" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            Layanan Resmi KAM UGM
        </span>
        <h1 class="catalog-title">Etalase Jasa</h1>
        <p class="catalog-subtitle">Berbagai layanan KAM UGM untuk memenuhi kebutuhanmu.</p>
    </div>
</section>

{{-- ═══════════════════ TOOLBAR / FILTERS ═══════════════════ --}}
<div class="catalog-toolbar">
    <div class="container-wide">
        <div class="catalog-toolbar-inner">

            {{-- Category Filter Chips --}}
            <div class="catalog-filter-chips">
                <a href="{{ route('jasa.index', array_filter(['search' => request('search')])) }}"
                   class="catalog-chip {{ empty($catSlug) ? 'active' : '' }}">
                    Semua Jasa
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('jasa.index', array_filter(['category' => $cat->slug, 'search' => request('search')])) }}"
                   class="catalog-chip {{ $catSlug === $cat->slug ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
                @endforeach
            </div>

            {{-- Search Box --}}
            <form action="{{ route('jasa.index') }}" method="GET" class="catalog-search-sort" id="jasa-filter-form">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <div class="catalog-search-box">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="2"/><path d="M16 16L21 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama layanan…" autocomplete="off">
                </div>
            </form>

        </div>
    </div>
</div>

{{-- ═══════════════════ MAIN CONTENT ═══════════════════ --}}
<section class="section-wrap jasa-wrap" style="padding-top: 36px; padding-bottom: 60px; min-height: 520px;">
    <div class="container-wide">

        {{-- Search / Filter Result Indicator --}}
        @if(request('search') || request('category'))
        <div style="display:flex; justify-content:space-between; align-items:center; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18); border-radius: 8px; padding: 12px 18px; margin-bottom: 24px; color: #fff;">
            <span>Menampilkan <strong>{{ $jasa->total() }}</strong> layanan
                @if(request('search'))
                    untuk pencarian "<strong>{{ request('search') }}</strong>"
                @endif
                @if($filterCategory)
                    dalam kategori "<strong>{{ $filterCategory->name }}</strong>"
                @endif
            </span>
            <a href="{{ route('jasa.index') }}" style="color: var(--gold); text-decoration: none; font-weight: 700; font-size: 13px;">✕ Reset Filter</a>
        </div>
        @else
        <div style="margin-bottom: 22px; font-size: 14px; color: rgba(255,255,255,0.75);">
            Tersedia <strong>{{ $jasa->total() }}</strong> layanan profesional dari KAM UGM
        </div>
        @endif

        {{-- Jasa Grid --}}
        @if($jasa->count() > 0)
        <div class="jasa-grid">
            @foreach($jasa as $item)
            <div class="jcard">
                <div class="jcard-img">
                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}">
                    <span class="jcard-cat-badge">{{ $item->badge ?? $item->category->name }}</span>
                    <a href="{{ route('produk.show', $item->slug ?? $item->id) }}" class="jcard-link-overlay" style="position:absolute; top:0; left:0; right:0; bottom:0;"></a>
                    <button class="jcard-toggle" onclick="toggleJasaCard(this)" aria-label="Detail" style="z-index: 2; position: relative;">+</button>
                </div>
                <div class="jcard-body">
                    <a href="{{ route('produk.show', $item->slug ?? $item->id) }}" class="jcard-name" style="text-decoration:none; color:inherit; display:block;">{{ $item->name }}</a>
                    @if(!empty($item->price_label))
                    <div class="jcard-price">{{ $item->price_label }}</div>
                    @endif

                    <div class="jcard-detail" style="display:none;">
                        <div class="jcard-stats">
                            <span>👁 {{ number_format($item->views_count, 0, ',', '.') }}</span>
                            <span>📋 {{ number_format($item->orders_count, 0, ',', '.') }} pesanan</span>
                        </div>
                        @if($item->description)
                        <p class="jcard-desc">{{ $item->description }}</p>
                        @endif
                        @if($item->duration_label && $item->duration_label !== '-')
                        <div class="jcard-meta">
                            <span>Durasi</span>
                            <span><strong>{{ $item->duration_label }}</strong></span>
                        </div>
                        @endif
                        <div class="jcard-cta-row">
                            @php $waNum = setting('whatsapp_number'); @endphp
                            @if($waNum)
                            <a href="{{ whatsapp_url($item->name) }}" class="jcard-btn-secondary" target="_blank" rel="noopener">Tanya Admin</a>
                            @endif
                            <a href="{{ route('checkout.jasa', $item->id) }}" class="jcard-btn-primary">Pesan →</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($jasa->hasPages())
        <div class="pagination-row" style="margin-top: 40px;">
            @for($i = 1; $i <= $jasa->lastPage(); $i++)
                <a href="{{ $jasa->url($i) }}" class="pgn-btn {{ $jasa->currentPage() == $i ? 'active' : '' }}">{{ $i }}</a>
            @endfor
        </div>
        @endif

        @else
        {{-- Empty State --}}
        <div style="text-align: center; padding: 60px 20px; background: rgba(255,255,255,0.06); border-radius: 12px; border: 1px dashed rgba(255,255,255,0.2); color: #fff;">
            <div style="font-size: 40px; margin-bottom: 12px;">🔍</div>
            <h3 style="font-size: 18px; font-weight: 700; color: #fff; margin-bottom: 6px;">Layanan Tidak Ditemukan</h3>
            <p style="font-size: 14px; color: rgba(255,255,255,0.7); margin-bottom: 20px;">Maaf, belum ada layanan yang cocok dengan pencarian atau kategori ini.</p>
            <a href="{{ route('jasa.index') }}" class="btn-outline-gold">Lihat Semua Jasa</a>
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

// Jasa card toggle
function toggleJasaCard(btn) {
    var card = btn.closest('.jcard');
    var detail = card.querySelector('.jcard-detail');
    var isOpen = detail.style.display === 'block';

    // Close all others
    document.querySelectorAll('.jcard-detail').forEach(function(d) {
        if (d !== detail) {
            d.style.display = 'none';
            var b = d.closest('.jcard').querySelector('.jcard-toggle');
            if (b) { b.textContent = '+'; b.classList.remove('rotated'); }
        }
    });

    detail.style.display = isOpen ? 'none' : 'block';
    btn.textContent = isOpen ? '+' : '×';
    btn.classList.toggle('rotated', !isOpen);
}
</script>

@endsection

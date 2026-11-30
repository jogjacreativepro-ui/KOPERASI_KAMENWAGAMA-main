@extends('layouts.app')

@section('title', 'Koperasi Keluarga Alumni Menwa UGM')

@section('content')

@include('partials.site-header', ['activeNav' => 'home', 'showSearch' => true])

{{-- ═══════════════════ HERO SECTION ═══════════════════ --}}
<section class="hero-section">
    <div class="hero-bg" style="background-image: url('{{ asset('images/hero_bg.png') }}?v=9');"></div>
    <div class="hero-overlay"></div>
    <div class="hero-container container-wide">
        <div class="hero-content">
            <span class="hero-eyebrow">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 7l10 5 10-5-10-5z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M2 17l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M2 12l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                {{ setting('hero_eyebrow') ?: 'Koperasi Resmi Alumni Menwa UGM' }}
            </span>
            @php
                $heroTitle = setting('hero_title');
                if ($heroTitle) {
                    $heroTitle = str_replace(['<span class="hero-amp">', '</span>'], '', $heroTitle);
                }
                $plainHeroTitle = trim(preg_replace('/\s+/', ' ', strip_tags($heroTitle)));
                if (!$heroTitle || $plainHeroTitle === 'DARI KORPS UNTUK KORPS') {
                    $heroTitle = 'Belanja &amp; Temukan<br>Layanan <span class="hero-accent">KAMENWAGAMA</span>';
                }
            @endphp
            <h1 class="hero-title">{!! $heroTitle !!}</h1>
            <p class="hero-desc">{{ setting('hero_paragraph') ?: 'Temukan berbagai barang merchandise, perlengkapan resmi, dan layanan profesional terbaik dari Koperasi Keluarga Alumni Resimen Mahasiswa UGM.' }}</p>
            <div class="hero-cta">
                <a href="{{ route('produk.index') }}" class="btn-hero-primary">
                    <span>Belanja Produk &rarr;</span>
                </a>
                <a href="{{ route('jasa.index') }}" class="btn-hero-secondary">
                    <span>Lihat Layanan &rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════ FEATURE STRIP ═══════════════════ --}}
<section class="feature-strip">
    <div class="container-wide">
        <div class="feature-grid">
            <div class="feature-item">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 2L2 7l10 5 10-5-10-5z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M2 17l10 5 10-5" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M2 12l10 5 10-5" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                </div>
                <div class="feature-text">
                    <strong>Barang Berkualitas</strong>
                    <span>Barang pilihan terbaik untuk anggota</span>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5l3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </div>
                <div class="feature-text">
                    <strong>Harga Terjangkau</strong>
                    <span>Harga khusus untuk komunitas Menwa</span>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 2a10 10 0 100 20A10 10 0 0012 2z" stroke="currentColor" stroke-width="1.8"/></svg>
                </div>
                <div class="feature-text">
                    <strong>Layanan Terpercaya</strong>
                    <span>Dikelola oleh pengurus koperasi</span>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.8"/><rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.8"/></svg>
                </div>
                <div class="feature-text">
                    <strong>Mudah &amp; Praktis</strong>
                    <span>Pesan online, proses cepat</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════ KATEGORI ═══════════════════ --}}
@if($categories->count() > 0)
<section class="section-wrap" id="kategori">
    <div class="container-wide">
        <div class="section-head">
            <h2>Kategori Pilihan</h2>
            <p>Telusuri barang &amp; layanan berdasarkan kategori</p>
        </div>
        <div class="category-strip">
            @foreach($categories as $cat)
            @php
                $targetUrl = $cat->type === 'jasa'
                    ? route('jasa.index', ['category' => $cat->slug])
                    : route('produk.index', ['category' => $cat->slug]);
            @endphp
            <a href="{{ $targetUrl }}" class="cat-chip">
                <span class="cat-chip-icon {{ $cat->type === 'jasa' ? 'cat-jasa' : 'cat-barang' }}">
                    @if($cat->type === 'jasa')
                        <svg viewBox="0 0 24 24" fill="none"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 2v6h6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    @else
                        <svg viewBox="0 0 24 24" fill="none"><rect x="2" y="7" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    @endif
                </span>
                <span class="cat-chip-name">{{ $cat->name }}</span>
                <span class="cat-chip-type {{ $cat->type }}">{{ ucfirst($cat->type) }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════ PRODUK UNGGULAN ═══════════════════ --}}
<section class="section-wrap" id="produk-unggulan" style="background: var(--bg-alt, #fafaf9);">
    <div class="container-wide">
        <div class="section-head">
            <h2>Barang Unggulan</h2>
            <p>Koleksi pilihan terbaik perlengkapan dan merchandise resmi KAM UGM</p>
        </div>

        <div class="product-grid-new">
            @forelse($featuredProducts as $item)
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
            @empty
            <p class="empty-notice">Belum ada barang unggulan.</p>
            @endforelse
        </div>

        <div class="section-cta-wrap">
            <a href="{{ route('produk.index') }}" class="btn-outline-green">
                <span>Lihat Semua Barang ({{ \App\Models\Product::where('type', 'barang')->count() }})</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════ JASA & LAYANAN ═══════════════════ --}}
<section class="section-wrap jasa-wrap" id="jasa-layanan">
    <div class="container-wide">
        <div class="section-head">
            <h2>Jasa &amp; Layanan</h2>
            <p>Layanan profesional dari KAM UGM untuk memenuhi berbagai kebutuhanmu</p>
        </div>

        <div class="jasa-grid">
            @forelse($featuredJasa as $item)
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
            @empty
            <p class="empty-notice">Belum ada layanan tersedia.</p>
            @endforelse
        </div>

        <div class="section-cta-wrap">
            <a href="{{ route('jasa.index') }}" class="btn-outline-gold">
                <span>Lihat Semua Jasa &amp; Layanan ({{ \App\Models\Product::where('type', 'jasa')->count() }})</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════ TENTANG KAMI ═══════════════════ --}}
<section class="about-section" id="tentang-kami">
    <div class="container-wide">
        <div class="about-grid">
            <div class="about-visual">
                <img src="{{ asset('images/about.jpg') }}" alt="Tentang Koperasi KAMENWAGAMA">
                <div class="about-visual-badge">
                    <span>Sejak 1974</span>
                    <small>Melayani Alumni Menwa UGM</small>
                </div>
            </div>
            <div class="about-copy">
                <span class="section-eyebrow">Tentang Kami</span>
                <h2>{{ setting('about_title') ?: ($aboutTitle ?? 'Keluarga Alumni Resimen Mahasiswa UGM') }}</h2>
                @php
                    $paragraphs = $aboutParagraphs ?? about_paragraphs();
                @endphp
                @forelse ($paragraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @empty
                    @if (setting('about_paragraph_1'))
                        <p>{{ setting('about_paragraph_1') }}</p>
                    @endif
                    @if (setting('about_paragraph_2'))
                        <p>{{ setting('about_paragraph_2') }}</p>
                    @endif
                    @if (setting('about_paragraph_3'))
                        <p>{{ setting('about_paragraph_3') }}</p>
                    @endif
                @endforelse
                <a href="{{ route('produk.index') }}" class="btn-about">Belanja Produk &rarr;</a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════ KONTAK / CTA BANNER ═══════════════════ --}}
<section class="cta-banner" id="kontak">
    <div class="container-wide">
        <div class="cta-content">
            <div class="cta-text">
                <h2>{{ setting('contact_title') ?: 'Temukan Barang & Layanan yang Kamu Butuhkan' }}</h2>
                <p>{{ setting('contact_description') ?: 'Bergabung bersama anggota Koperasi KAMENWAGAMA dan nikmati kemudahan berbelanja perlengkapan serta layanan terpercaya' }}</p>
                @php $codLoc = setting('cod_location'); @endphp
                @if($codLoc)
                    <div style="margin-top:10px; font-size:13px; color:rgba(255,255,255,0.92); display:flex; align-items:center; gap:8px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>{{ $codLoc }}</span>
                    </div>
                @endif
            </div>
            <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
                <a href="{{ route('produk.index') }}" class="btn-cta" style="background:#fff; color:var(--green-dark);">Jelajahi Barang & Jasa</a>
                @php $waNum = setting('whatsapp_number'); @endphp
                @if($waNum)
                <a href="{{ whatsapp_url() }}" class="btn-cta" target="_blank" rel="noopener">Hubungi WhatsApp</a>
                @endif
            </div>
        </div>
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

// Active navigation highlight & scrollspy for Tentang & Kontak
(function() {
    var navBeranda = document.getElementById('nav-beranda');
    var navTentang = document.getElementById('nav-tentang');
    var navKontak = document.getElementById('nav-kontak');
    var secTentang = document.getElementById('tentang-kami');
    var secKontak = document.getElementById('kontak');

    if (!navBeranda || !navTentang || !navKontak) return;

    function setActive(targetNav) {
        [navBeranda, navTentang, navKontak].forEach(function(el) {
            if (el) el.classList.remove('active');
        });
        if (targetNav) targetNav.classList.add('active');
    }

    var isManualScroll = false;
    var manualScrollTimeout = null;

    function handleAnchorClick(navEl) {
        setActive(navEl);
        isManualScroll = true;
        clearTimeout(manualScrollTimeout);
        manualScrollTimeout = setTimeout(function() { isManualScroll = false; }, 900);
        if (window.innerWidth <= 768) {
            var nav = document.getElementById('main-nav');
            var burger = document.getElementById('hdr-hamburger');
            if (nav) nav.classList.remove('open');
            if (burger) burger.classList.remove('open');
        }
    }

    navTentang.addEventListener('click', function() { handleAnchorClick(navTentang); });
    navKontak.addEventListener('click', function() { handleAnchorClick(navKontak); });
    navBeranda.addEventListener('click', function() { handleAnchorClick(navBeranda); });

    function updateActiveOnScroll() {
        if (isManualScroll) return;

        var scrollY = window.scrollY || window.pageYOffset;
        var headerOffset = 120;

        var docHeight = document.documentElement.scrollHeight;
        var winHeight = window.innerHeight;
        var isNearBottom = (scrollY + winHeight >= docHeight - 140);

        if (secKontak) {
            var kontakTop = secKontak.offsetTop - headerOffset;
            if (isNearBottom || scrollY >= kontakTop) {
                setActive(navKontak);
                return;
            }
        }

        if (secTentang) {
            var tentangTop = secTentang.offsetTop - headerOffset;
            if (scrollY >= tentangTop) {
                setActive(navTentang);
                return;
            }
        }

        setActive(navBeranda);
    }

    window.addEventListener('scroll', updateActiveOnScroll, { passive: true });

    if (window.location.hash === '#tentang-kami') {
        setActive(navTentang);
    } else if (window.location.hash === '#kontak') {
        setActive(navKontak);
    } else {
        updateActiveOnScroll();
    }
})();
</script>

@endsection

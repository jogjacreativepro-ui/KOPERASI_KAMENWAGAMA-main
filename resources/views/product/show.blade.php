@extends('layouts.app')

@section('title', $product->name . ' - Koperasi KAM UGM')

@section('content')

@include('partials.site-header', [
    'activeNav' => $product->type === 'barang' ? 'produk' : 'jasa',
    'showSearch' => false,
])

{{-- BREADCRUMB --}}
<div class="pd-breadcrumb">
    <div class="container-wide">
        <nav class="pd-breadnav">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="sep">&rsaquo;</span>
            <a href="{{ $product->type === 'barang' ? route('produk.index') : route('jasa.index') }}">{{ $product->type === 'barang' ? 'Barang' : 'Jasa' }}</a>
            <span class="sep">&rsaquo;</span>
            <a href="{{ ($product->type === 'barang' ? route('produk.index') : route('jasa.index')) . ($product->category ? '?category=' . $product->category->slug : '') }}">{{ $product->category->name ?? '' }}</a>
            <span class="sep">&rsaquo;</span>
            <span class="current">{{ Str::limit($product->name, 40) }}</span>
        </nav>
    </div>
</div>

{{-- MAIN DETAIL --}}
<section class="pd-section">
    <div class="container-wide">
        <div class="pd-grid">

            {{-- ═══════════════════════════════════════════════════════════ --}}
            {{-- LEFT: MARKETPLACE MEDIA CAROUSEL / SLIDER                   --}}
            {{-- ═══════════════════════════════════════════════════════════ --}}
            @php
                $mediaItems = $product->media()->orderBy('sort_order')->get();
                if ($mediaItems->isEmpty()) {
                    $mediaItems = collect([
                        (object)[
                            'type' => 'image',
                            'url'  => $product->imageUrl(),
                            'is_primary' => true
                        ]
                    ]);
                }
            @endphp

            <div class="pd-media">
                <div class="pd-carousel" id="pd-carousel" tabindex="0">
                    {{-- Main Viewport --}}
                    <div class="pd-carousel-viewport" id="pd-carousel-viewport">
                        @foreach ($mediaItems as $idx => $item)
                            <div class="pd-carousel-slide {{ $idx === 0 ? 'active' : '' }}" data-slide="{{ $idx }}" data-type="{{ $item->type }}">
                                @if ($item->type === 'video')
                                    <div class="pd-video-container">
                                        <video src="{{ method_exists($item, 'url') ? $item->url() : $item->url }}" controls playsinline preload="metadata" class="pd-carousel-video"></video>
                                    </div>
                                @else
                                    <img src="{{ method_exists($item, 'url') ? $item->url() : $item->url }}" alt="{{ $product->name }} - Foto {{ $idx + 1 }}" class="pd-carousel-img" loading="{{ $idx === 0 ? 'eager' : 'lazy' }}">
                                @endif
                            </div>
                        @endforeach

                        {{-- Badge Overlay --}}
                        @if($product->badge)
                            <span class="pd-badge-overlay {{ strtolower($product->badge) === 'terlaris' ? 'badge-gold' : 'badge-green' }}">{{ $product->badge }}</span>
                        @endif

                        {{-- Navigation Arrows (only if > 1 media) --}}
                        @if ($mediaItems->count() > 1)
                            <button type="button" class="pd-carousel-arrow pd-prev" onclick="changeSlide(-1)" aria-label="Media Sebelumnya">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                            </button>
                            <button type="button" class="pd-carousel-arrow pd-next" onclick="changeSlide(1)" aria-label="Media Selanjutnya">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </button>

                            {{-- Counter Pill (e.g. 1 / 5) --}}
                            <div class="pd-carousel-counter">
                                <span id="current-slide-num">1</span> / {{ $mediaItems->count() }}
                            </div>
                        @endif
                    </div>

                    {{-- Horizontal Thumbnails Slider --}}
                    @if ($mediaItems->count() > 1)
                        <div class="pd-thumbnails-slider" id="pd-thumbnails-slider">
                            @foreach ($mediaItems as $idx => $item)
                                <button type="button" class="pd-thumb-btn {{ $idx === 0 ? 'active' : '' }}" onclick="selectSlide({{ $idx }})" data-index="{{ $idx }}" aria-label="Thumbnail {{ $idx + 1 }}">
                                    @if ($item->type === 'video')
                                        <div class="pd-thumb-video-icon">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                                        </div>
                                        <video src="{{ method_exists($item, 'url') ? $item->url() : $item->url }}#t=0.5" preload="metadata" muted></video>
                                    @else
                                        <img src="{{ method_exists($item, 'url') ? $item->url() : $item->url }}" alt="Thumbnail {{ $idx + 1 }}">
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    @endif

                    {{-- Share row --}}
                    <div class="pd-share-row">
                        <span>Bagikan:</span>
                        <a href="https://wa.me/?text={{ urlencode($product->name . ' - ' . url()->current()) }}" target="_blank" class="pd-share-btn" title="WhatsApp">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a7.2 7.2 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        </a>
                        <a href="#" class="pd-share-btn" onclick="navigator.clipboard.writeText(window.location.href); this.title='Disalin!'; return false;" title="Salin Link">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Info --}}
            <div class="pd-info">
                <div class="pd-info-inner">
                    <div class="pd-tags">
                        <span class="pd-tag-type {{ $product->type }}">{{ ucfirst($product->type) }}</span>
                        <span class="pd-tag-cat">{{ $product->category->name ?? '' }}</span>
                        @if($product->is_trending)
                            <span class="pd-tag-trend">🔥 Trending</span>
                        @endif
                    </div>

                    <h1 class="pd-title">{{ $product->name }}</h1>

                    <div class="pd-stats-row">
                        <div class="pd-rating" style="cursor:pointer;" onclick="openReviewTab()" title="Lihat penilaian pembeli">
                            <span id="pd-header-stars" style="display:inline-flex; gap:2px; vertical-align:middle;">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="{{ $i <= round($product->rating) ? '#f59e0b' : '#e2e8f0' }}"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                @endfor
                            </span>
                            <span class="pd-rating-num" id="pd-header-rating-num">{{ $product->rating > 0 ? number_format($product->rating, 1) : 'Belum ada penilaian' }}</span>
                        </div>
                        <div class="pd-divider-v"></div>
                        <span class="pd-stat" style="cursor:pointer;" onclick="openReviewTab()" title="Lihat ulasan">
                            <span id="pd-header-review-count">{{ number_format($product->review_count, 0, ',', '.') }}</span> Ulasan
                        </span>
                        <div class="pd-divider-v"></div>
                        <span class="pd-stat">{{ number_format($product->sold_count > 0 ? $product->sold_count : $product->orders_count, 0, ',', '.') }} Terjual</span>
                    </div>

                    <div class="pd-price-box">
                        <div class="pd-price-main">{{ $product->price_label }}</div>
                        @if($product->is_trending && $product->latest_purchase_label)
                            <div class="pd-trending-note live-purchase-time" data-purchased-at="{{ $product->latest_purchased_at?->toISOString() }}">
                                🔥 {{ $product->latest_purchase_label }}
                            </div>
                        @endif
                    </div>

                    @if($product->type === 'jasa' && $product->duration_label && $product->duration_label !== '-')
                    <div class="pd-spec-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5l3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        <span class="pd-spec-label">Durasi Layanan:</span>
                        <strong>{{ $product->duration_label }}</strong>
                    </div>
                    @endif

                    @if($product->type === 'barang')
                    <div class="pd-spec-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z" stroke="currentColor" stroke-width="1.8"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" stroke="currentColor" stroke-width="1.8"/></svg>
                        <span class="pd-spec-label">Stok:</span>
                        @if($product->stock > 0)
                            <strong style="color: #16a34a;">{{ $product->stock }} unit tersedia</strong>
                        @else
                            <strong style="color: #dc2626;">Stok Habis</strong>
                        @endif
                    </div>

                    @if($product->stock > 0)
                    <div class="pd-qty-row">
                        <span class="pd-qty-label">Jumlah</span>
                        <div class="pd-qty-ctrl">
                            <button type="button" class="pd-qty-btn" id="qty-minus">&minus;</button>
                            <input type="number" id="qty-input" value="1" min="1" max="{{ $product->stock }}" class="pd-qty-input">
                            <button type="button" class="pd-qty-btn" id="qty-plus">+</button>
                        </div>
                    </div>
                    @endif
                    @endif

                    <div class="pd-actions">
                        @if($product->type === 'barang')
                        @if($product->stock > 0)
                        <button type="button" id="btn-add-cart" class="pd-btn-cart" onclick="addToCart()">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 4H5L7.2 15.2C7.4 16.2 8.3 17 9.3 17H17.5C18.4 17 19.2 16.4 19.5 15.5L21 9H6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9.5" cy="20" r="1.2" fill="currentColor"/><circle cx="17.5" cy="20" r="1.2" fill="currentColor"/></svg>
                            Masukkan Keranjang
                        </button>
                        <a href="{{ route('checkout.barang', $product->id) }}" id="btn-buy-now" class="pd-btn-buy">
                            Beli Sekarang
                        </a>
                        @else
                        <button type="button" class="pd-btn-cart" disabled style="opacity:.45; cursor:not-allowed; pointer-events:none;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 4H5L7.2 15.2C7.4 16.2 8.3 17 9.3 17H17.5C18.4 17 19.2 16.4 19.5 15.5L21 9H6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9.5" cy="20" r="1.2" fill="currentColor"/><circle cx="17.5" cy="20" r="1.2" fill="currentColor"/></svg>
                            Keranjang
                        </button>
                        <span class="pd-btn-buy" style="opacity:.45; cursor:not-allowed; pointer-events:none; display:inline-flex; align-items:center; justify-content:center; gap:6px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.8"/><path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            Stok Habis
                        </span>
                        @endif
                        @else
                        @php $waNum = setting('whatsapp_number'); @endphp
                        @if($waNum)
                        <a href="{{ whatsapp_url($product->name) }}" target="_blank" rel="noopener" class="pd-btn-cart">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a7.2 7.2 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                            Tanya Admin
                        </a>
                        @endif
                        <a href="{{ route('checkout.jasa', $product->id) }}" class="pd-btn-buy">
                            Pesan Sekarang &rarr;
                        </a>
                        @endif
                    </div>

                    <div class="pd-trust-row">
                        <div class="pd-trust-item">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="1.8"/></svg>
                            <span>Transaksi Aman</span>
                        </div>
                        <div class="pd-trust-item">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.8"/></svg>
                            <span>Barang Terpercaya</span>
                        </div>
                        <div class="pd-trust-item">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M3 3h18l-2 9H5L3 3z" stroke="currentColor" stroke-width="1.8"/><circle cx="9" cy="20" r="1" fill="currentColor"/><circle cx="17" cy="20" r="1" fill="currentColor"/></svg>
                            <span>Koperasi Resmi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABS --}}
        <div class="pd-tabs-section">
            <div class="pd-tabs-header">
                <button class="pd-tab active" onclick="switchPdTab(event, 'desc')">📄 Deskripsi Barang</button>
                <button class="pd-tab" onclick="switchPdTab(event, 'spec')">📋 Spesifikasi</button>
                <button class="pd-tab" onclick="switchPdTab(event, 'review')">⭐ Penilaian (<span id="pd-tab-review-count">{{ $product->review_count }}</span>)</button>
            </div>

            <div id="pd-tab-desc" class="pd-tab-pane active">
                <div class="pd-desc-content">{{ $product->description ?: 'Belum ada deskripsi untuk barang ini.' }}</div>
            </div>

            <div id="pd-tab-spec" class="pd-tab-pane">
                <div class="pd-spec-table">
                    <div class="pd-spec-item"><div class="pd-spec-key">Nama Barang</div><div class="pd-spec-val">{{ $product->name }}</div></div>
                    <div class="pd-spec-item"><div class="pd-spec-key">Kategori</div><div class="pd-spec-val">{{ $product->category->name ?? '-' }}</div></div>
                    <div class="pd-spec-item"><div class="pd-spec-key">Tipe</div><div class="pd-spec-val">{{ ucfirst($product->type) }}</div></div>
                    @if($product->type === 'barang')
                    <div class="pd-spec-item"><div class="pd-spec-key">Stok</div><div class="pd-spec-val">{{ $product->stock > 0 ? $product->stock . ' unit' : 'Hubungi admin' }}</div></div>
                    @endif
                    @if($product->type === 'jasa' && $product->duration_label)
                    <div class="pd-spec-item"><div class="pd-spec-key">Durasi</div><div class="pd-spec-val">{{ $product->duration_label }}</div></div>
                    @endif
                    @if($product->specification)
                    <div class="pd-spec-item"><div class="pd-spec-key">Detail</div><div class="pd-spec-val" style="white-space:pre-wrap;">{{ $product->specification }}</div></div>
                    @endif
                    <div class="pd-spec-item"><div class="pd-spec-key">Total Terjual</div><div class="pd-spec-val">{{ number_format($product->sold_count > 0 ? $product->sold_count : $product->orders_count, 0, ',', '.') }} item</div></div>
                </div>
            </div>

            <div id="pd-tab-review" class="pd-tab-pane">
                {{-- Status Alerts --}}
                @if(session('status_review'))
                    <div style="background:#dcfce7; color:#15803d; border:1.5px solid #86efac; padding:12px 18px; border-radius:10px; margin-bottom:20px; font-size:14px; font-weight:600; display:flex; align-items:center; gap:8px;">
                        <span style="font-size:18px;">✓</span> {{ session('status_review') }}
                    </div>
                @endif
                <div id="review-ajax-alert" style="display:none; background:#dcfce7; color:#15803d; border:1.5px solid #86efac; padding:12px 18px; border-radius:10px; margin-bottom:20px; font-size:14px; font-weight:600; align-items:center; gap:8px;">
                    <span style="font-size:18px;">✓</span> <span class="alert-msg"></span>
                </div>

                @if($errors->any())
                    <div style="background:#fee2e2; color:#991b1b; border:1.5px solid #fca5a5; padding:12px 18px; border-radius:10px; margin-bottom:20px; font-size:14px;">
                        <ul style="margin:0; padding-left:18px;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Summary Header --}}
                <div class="pd-review-summary">
                    <div class="pd-review-score-wrap">
                        <div class="pd-score-big" id="pd-score-num">{{ $product->rating > 0 ? number_format($product->rating, 1) : '-' }}</div>
                        <div>
                            <div class="pd-score-stars" id="pd-summary-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="{{ $i <= round($product->rating) ? '#f59e0b' : '#e2e8f0' }}"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                @endfor
                            </div>
                            <div style="font-size:13px; color:#6b7280;" id="pd-summary-count">Berdasarkan {{ $product->review_count }} ulasan pembeli</div>
                        </div>
                    </div>
                    <div>
                        <button type="button" class="btn-open-review" onclick="toggleReviewForm()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Tulis Penilaian
                        </button>
                    </div>
                </div>

                {{-- Form Penilaian (Toggleable) --}}
                <div id="review-form-card" class="pd-review-form-card" style="display: {{ $errors->any() ? 'block' : 'none' }};">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                        <h4 style="margin:0; font-size:16px; font-weight:700; color:#0f172a;">Berikan Penilaian &amp; Ulasan Barang</h4>
                        <button type="button" onclick="toggleReviewForm()" style="background:none; border:none; font-size:22px; color:#94a3b8; cursor:pointer; line-height:1;" title="Tutup">&times;</button>
                    </div>

                    <form id="product-review-form" action="{{ route('produk.review', $product->id) }}" method="POST" onsubmit="handleReviewSubmit(event)">
                        @csrf
                        <div style="margin-bottom:18px;">
                            <label style="display:block; font-size:13px; font-weight:600; color:#334155; margin-bottom:8px;">Beri Rating Bintang <span style="color:#dc2626;">*</span></label>
                            <div class="pd-star-picker" id="star-picker">
                                @for($s = 1; $s <= 5; $s++)
                                    <button type="button" class="pd-star-btn active" data-val="{{ $s }}" onclick="setReviewRating({{ $s }})" onmouseover="hoverReviewRating({{ $s }})" onmouseout="resetReviewHover()" title="{{ $s }} Bintang">
                                        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    </button>
                                @endfor
                                <span class="pd-star-label" id="star-label-text">5 / 5 - Sangat Puas</span>
                            </div>
                            <input type="hidden" name="rating" id="review-rating-input" value="5">
                        </div>

                        <div style="margin-bottom:14px;">
                            <label style="display:block; font-size:13px; font-weight:600; color:#334155; margin-bottom:6px;">Nama Lengkap <span style="color:#dc2626;">*</span></label>
                            <input type="text" name="customer_name" class="pd-form-input" required placeholder="Nama Anda (contoh: Ahmad Fauzi)" value="{{ old('customer_name') }}" maxlength="100">
                        </div>

                        <div style="margin-bottom:18px;">
                            <label style="display:block; font-size:13px; font-weight:600; color:#334155; margin-bottom:6px;">Ulasan Anda (opsional)</label>
                            <textarea name="comment" class="pd-form-textarea" rows="3" placeholder="Ceritakan kepuasan Anda mengenai barang atau jasa ini..." maxlength="1000">{{ old('comment') }}</textarea>
                        </div>

                        <div style="display:flex; gap:10px; align-items:center;">
                            <button type="submit" id="btn-submit-review" class="btn-open-review">
                                Kirim Penilaian
                            </button>
                            <button type="button" onclick="toggleReviewForm()" style="background:#f1f5f9; color:#475569; border:none; border-radius:8px; padding:10px 18px; font-size:14px; font-weight:600; cursor:pointer;">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Daftar Ulasan / List Reviews --}}
                <div id="reviews-list-container">
                    @if($product->reviews && $product->reviews->count() > 0)
                        <div id="reviews-list">
                            @foreach($product->reviews as $rev)
                                <div class="pd-review-item">
                                    <div class="pd-review-header">
                                        <div class="pd-review-user">
                                            <div class="pd-user-avatar">
                                                {{ strtoupper(substr($rev->customer_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="pd-user-name">
                                                    {{ $rev->customer_name }}
                                                    <span class="pd-verified-badge">✓ Pembeli</span>
                                                </div>
                                                <div class="pd-score-stars" style="margin:2px 0;">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ $i <= $rev->rating ? '#f59e0b' : '#e2e8f0' }}"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pd-review-date">
                                            {{ $rev->created_at->format('d M Y, H:i') }}
                                        </div>
                                    </div>
                                    @if($rev->comment)
                                        <div class="pd-review-comment">{{ $rev->comment }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="pd-no-review" id="no-review-box">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            <p>Belum ada ulasan untuk barang ini</p>
                            <span>Jadilah orang pertama yang membeli dan memberikan ulasan!</span>
                            <button type="button" class="btn-open-review" style="margin-top:14px;" onclick="toggleReviewForm()">
                                Beri Penilaian Pertama
                            </button>
                        </div>
                        <div id="reviews-list" style="display:none;"></div>
                    @endif
                </div>
            </div>
        </div>

        {{-- RELATED PRODUCTS --}}
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="pd-related">
            <h3 class="pd-related-title">Barang Terkait</h3>
            <div class="pd-related-grid">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('produk.show', $related->slug ?? $related->id) }}" class="pd-related-card">
                        <div class="pd-related-img">
                            <img src="{{ $related->imageUrl() }}" alt="{{ $related->name }}" loading="lazy">
                        </div>
                        <div class="pd-related-info">
                            <div class="pd-related-name">{{ Str::limit($related->name, 28) }}</div>
                            <div class="pd-related-price">{{ $related->price_label }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>

{{-- STYLES --}}
<style>
.pd-section{background:#f8fafc;padding:24px 0 60px;min-height:80vh;}
.pd-grid{display:grid;grid-template-columns:440px 1fr;gap:36px;background:white;border-radius:16px;box-shadow:0 2px 16px rgba(0,0,0,.07);padding:32px;margin-bottom:24px;}
@media(max-width:960px){.pd-grid{grid-template-columns:1fr; gap:24px; padding:20px;}}

/* Marketplace Carousel Styles */
.pd-carousel{position:relative; width:100%; display:flex; flex-direction:column; outline:none;}
.pd-carousel-viewport{position:relative; width:100%; aspect-ratio:1; border-radius:14px; overflow:hidden; background:#0f172a; border:1px solid #e2e8f0; user-select:none; touch-action:pan-y;}
.pd-carousel-slide{position:absolute; inset:0; opacity:0; visibility:hidden; transition:opacity .25s ease, transform .25s ease; display:flex; align-items:center; justify-content:center; background:#ffffff;}
.pd-carousel-slide.active{opacity:1; visibility:visible; z-index:2;}
.pd-carousel-img{width:100%; height:100%; object-fit:cover;}
.pd-video-container{width:100%; height:100%; background:#000000; display:flex; align-items:center; justify-content:center;}
.pd-carousel-video{width:100%; height:100%; object-fit:contain; outline:none;}

/* Navigation Arrows */
.pd-carousel-arrow{position:absolute; top:50%; transform:translateY(-50%); width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,0.92); border:1px solid rgba(0,0,0,0.08); box-shadow:0 4px 12px rgba(0,0,0,0.15); color:#1e293b; cursor:pointer; display:flex; align-items:center; justify-content:center; z-index:10; transition:all .2s; backdrop-filter:blur(4px);}
.pd-carousel-arrow:hover{background:#008F4C; color:white; transform:translateY(-50%) scale(1.08); box-shadow:0 6px 16px rgba(0,143,76,0.35);}
.pd-carousel-arrow.pd-prev{left:12px;}
.pd-carousel-arrow.pd-next{right:12px;}

/* Counter Pill */
.pd-carousel-counter{position:absolute; bottom:14px; right:14px; background:rgba(15,23,42,0.75); color:white; padding:4px 11px; border-radius:20px; font-size:12px; font-weight:600; z-index:10; backdrop-filter:blur(4px); letter-spacing:0.5px;}

/* Thumbnails Slider */
.pd-thumbnails-slider{display:flex; gap:10px; margin-top:14px; overflow-x:auto; padding-bottom:6px; scrollbar-width:thin; scroll-behavior:smooth;}
.pd-thumbnails-slider::-webkit-scrollbar{height:5px;}
.pd-thumbnails-slider::-webkit-scrollbar-thumb{background:#cbd5e1; border-radius:10px;}
.pd-thumb-btn{flex-shrink:0; width:72px; height:72px; border-radius:10px; overflow:hidden; border:2.5px solid transparent; cursor:pointer; padding:0; background:#f1f5f9; position:relative; transition:all .2s; outline:none;}
.pd-thumb-btn:hover{border-color:#86efac; transform:translateY(-1px);}
.pd-thumb-btn.active{border-color:#008F4C; box-shadow:0 0 0 2px rgba(0,143,76,0.25);}
.pd-thumb-btn img, .pd-thumb-btn video{width:100%; height:100%; object-fit:cover; pointer-events:none;}
.pd-thumb-video-icon{position:absolute; inset:0; background:rgba(0,0,0,0.35); display:flex; align-items:center; justify-content:center; color:white; z-index:2;}

/* Badge */
.pd-badge-overlay{position:absolute; top:14px; left:14px; padding:5px 14px; border-radius:20px; font-size:12px; font-weight:700; text-transform:uppercase; color:white; z-index:10;}
.badge-gold{background:linear-gradient(135deg,#f59e0b,#d97706); box-shadow:0 2px 8px rgba(217,119,6,0.35);}
.badge-green{background:linear-gradient(135deg,#16a34a,#14532d); box-shadow:0 2px 8px rgba(22,163,74,0.35);}

/* Share links */
.pd-share-row{display:flex; align-items:center; gap:10px; margin-top:16px; font-size:13px; color:#6b7280;}
.pd-share-btn{display:flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:8px; background:#f1f5f9; color:#64748b; text-decoration:none; transition:all .2s;}
.pd-share-btn:hover{background:var(--primary); color:white;}

/* Product Info */
.pd-info-inner{display:flex; flex-direction:column; gap:18px;}
.pd-tags{display:flex; align-items:center; gap:8px; flex-wrap:wrap;}
.pd-tag-type{padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600;}
.pd-tag-type.barang{background:#dcfce7; color:#15803d;}
.pd-tag-type.jasa{background:#dbeafe; color:#1d4ed8;}
.pd-tag-cat{padding:3px 10px; border-radius:20px; font-size:12px; background:#f3f4f6; color:#6b7280;}
.pd-tag-trend{padding:3px 10px; border-radius:20px; font-size:12px; background:#fef3c7; color:#92400e; font-weight:600;}
.pd-title{font-size:24px; font-weight:700; color:#111827; margin:0; line-height:1.3;}
.pd-stats-row{display:flex; align-items:center; gap:10px; font-size:13px; flex-wrap:wrap;}
.pd-rating{display:flex; align-items:center; gap:3px;}
.pd-rating-num{font-weight:600; color:#111827; margin-left:4px; font-size:13px;}
.pd-divider-v{width:1px; height:14px; background:#e2e8f0;}
.pd-stat{color:#6b7280;}
.pd-price-box{background:linear-gradient(135deg,#f0fdf4,#dcfce7); border:1px solid #bbf7d0; border-radius:12px; padding:18px 22px;}
.pd-price-main{font-size:36px; font-weight:800; color:var(--primary); line-height:1;}
.pd-trending-note{font-size:12px; color:#d97706; margin-top:6px; font-weight:500;}
.pd-spec-row{display:flex; align-items:center; gap:8px; font-size:14px; color:#111827;}
.pd-spec-label{color:#6b7280;}
.pd-qty-row{display:flex; align-items:center; gap:16px;}
.pd-qty-label{font-size:14px; color:#6b7280; width:70px;}
.pd-qty-ctrl{display:flex; align-items:center; border:1.5px solid #e2e8f0; border-radius:8px; overflow:hidden;}
.pd-qty-btn{background:white; border:none; padding:10px 16px; cursor:pointer; font-size:18px; color:#111827; transition:background .15s; line-height:1;}
.pd-qty-btn:hover{background:#f8fafc;}
.pd-qty-input{width:56px; text-align:center; border:none; font-size:15px; font-weight:600; color:#111827; outline:none; -moz-appearance:textfield;}
.pd-qty-input::-webkit-inner-spin-button, .pd-qty-input::-webkit-outer-spin-button{-webkit-appearance:none;}
.pd-actions{display:flex; gap:12px;}
.pd-btn-cart{flex:1; padding:14px 12px; border:2px solid var(--primary); background:rgba(46,125,70,.05); color:var(--primary); border-radius:10px; font-weight:700; font-size:14px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px; text-decoration:none; transition:all .2s;}
.pd-btn-cart:hover{background:rgba(46,125,70,.12); transform:translateY(-1px);}
.pd-btn-buy{flex:1; padding:14px 12px; background:linear-gradient(135deg,#008F4C,#075B3A); color:white; border-radius:10px; font-weight:700; font-size:14px; cursor:pointer; display:flex; align-items:center; justify-content:center; text-decoration:none; border:none; transition:all .2s; box-shadow:0 4px 14px rgba(7,91,58,.35);}
.pd-btn-buy:hover{background:linear-gradient(135deg,#009E54,#008F4C); transform:translateY(-2px); box-shadow:0 6px 20px rgba(7,91,58,.45);}
.pd-trust-row{display:flex; gap:16px; flex-wrap:wrap; padding-top:14px; border-top:1px solid #f4f6f8;}
.pd-trust-item{display:flex; align-items:center; gap:6px; font-size:12px; color:#6b7280;}
.pd-tabs-section{background:white; border-radius:16px; box-shadow:0 2px 16px rgba(0,0,0,.07); margin-bottom:24px; overflow:hidden;}
.pd-tabs-header{display:flex; border-bottom:1px solid #eaeaea; padding:0 24px; gap:4px; overflow-x:auto;}
.pd-tab{background:none; border:none; border-bottom:3px solid transparent; padding:16px 20px; font-size:15px; font-weight:500; color:#6b7280; cursor:pointer; white-space:nowrap; transition:all .2s; margin-bottom:-1px;}
.pd-tab.active{color:var(--primary); border-bottom-color:var(--primary); font-weight:700;}
.pd-tab-pane{padding:28px; display:none;}
.pd-tab-pane.active{display:block;}
.pd-desc-content{font-size:15px; line-height:1.85; color:#374151; white-space:pre-wrap; max-width:800px;}
.pd-spec-table{max-width:720px;}
.pd-spec-item{display:grid; grid-template-columns:200px 1fr; border-bottom:1px solid #f4f6f8; padding:12px 0;}
.pd-spec-key{color:#6b7280; font-size:14px;}
.pd-spec-val{font-weight:500; font-size:14px; color:#111827;}
.pd-review-summary{display:flex; justify-content:space-between; align-items:center; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px 24px; margin-bottom:24px; flex-wrap:wrap; gap:16px;}
.pd-review-score-wrap{display:flex; gap:20px; align-items:center;}
.pd-score-big{font-size:48px; font-weight:800; color:#0f172a; line-height:1;}
.pd-score-stars{display:flex; gap:3px; margin:4px 0;}
.btn-open-review{display:inline-flex; align-items:center; gap:8px; background:linear-gradient(135deg,#075B3A,#008F4C); color:white; border:none; padding:10px 20px; border-radius:10px; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; transition:all .2s; box-shadow:0 3px 10px rgba(7,91,58,.25);}
.btn-open-review:hover{background:linear-gradient(135deg,#008F4C,#009E54); transform:translateY(-1px); box-shadow:0 6px 16px rgba(7,91,58,.35);}
.pd-review-form-card{background:white; border:1.5px solid #cbd5e1; border-radius:12px; padding:24px; margin-bottom:28px; box-shadow:0 4px 20px rgba(0,0,0,.06); animation:fadeIn .3s ease;}
.pd-star-picker{display:flex; align-items:center; gap:4px; margin-top:4px;}
.pd-star-btn{background:none; border:none; cursor:pointer; padding:2px; color:#cbd5e1; transition:transform .15s, color .15s; line-height:1;}
.pd-star-btn:hover{transform:scale(1.2);}
.pd-star-btn.active{color:#f59e0b;}
.pd-star-label{font-size:13px; font-weight:600; color:#475569; margin-left:12px;}
.pd-form-input{width:100%; border:1.5px solid #cbd5e1; border-radius:8px; padding:10px 14px; font-size:14px; color:#1e293b; outline:none; transition:border-color .2s; box-sizing:border-box;}
.pd-form-input:focus{border-color:#075B3A;}
.pd-form-textarea{width:100%; border:1.5px solid #cbd5e1; border-radius:8px; padding:10px 14px; font-size:14px; color:#1e293b; outline:none; transition:border-color .2s; resize:vertical; box-sizing:border-box; font-family:inherit;}
.pd-form-textarea:focus{border-color:#075B3A;}
.pd-review-item{padding:18px 0; border-bottom:1px solid #f1f5f9;}
.pd-review-item:last-child{border-bottom:none;}
.pd-review-header{display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px;}
.pd-review-user{display:flex; align-items:center; gap:12px;}
.pd-user-avatar{width:38px; height:38px; border-radius:50%; background:linear-gradient(135deg,#075B3A,#008F4C); color:white; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:15px;}
.pd-user-name{font-weight:700; font-size:14px; color:#0f172a; display:flex; align-items:center; gap:6px;}
.pd-verified-badge{font-size:11px; background:#dcfce7; color:#15803d; padding:2px 6px; border-radius:4px; font-weight:600;}
.pd-review-date{font-size:12px; color:#94a3b8;}
.pd-review-comment{font-size:14px; line-height:1.6; color:#334155; padding-left:50px;}
.pd-no-review{display:flex; flex-direction:column; align-items:center; gap:8px; padding:50px; color:#6b7280; text-align:center;}
.pd-no-review p{font-weight:500; font-size:16px; margin:0;}
.pd-no-review span{font-size:13px;}
@media(max-width:640px){
    .pd-review-summary{flex-direction:column; align-items:flex-start;}
    .pd-review-comment{padding-left:0;}
}
@keyframes fadeIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}
.pd-related{background:white; border-radius:16px; padding:28px; box-shadow:0 2px 16px rgba(0,0,0,.07);}
.pd-related-title{font-size:18px; font-weight:700; margin:0 0 20px; color:#111827;}
.pd-related-grid{display:grid; grid-template-columns:repeat(auto-fill,minmax(140px,1fr)); gap:14px;}
.pd-related-card{text-decoration:none; border-radius:10px; overflow:hidden; border:1px solid #eaeaea; transition:all .2s; background:white;}
.pd-related-card:hover{box-shadow:0 4px 16px rgba(0,0,0,.1); transform:translateY(-3px);}
.pd-related-img{height:120px; background:#f4f6f8; overflow:hidden;}
.pd-related-img img{width:100%; height:100%; object-fit:cover;}
.pd-related-info{padding:10px;}
.pd-related-name{font-size:12px; color:#374151; font-weight:500; line-height:1.3; margin-bottom:4px;}
.pd-related-price{font-size:12px; color:var(--primary); font-weight:700;}
</style>

{{-- SCRIPTS --}}
<script>
// ─── CAROUSEL LOGIC ───────────────────────────────────────────────────────────
let currentSlideIndex = 0;
const slides = document.querySelectorAll('.pd-carousel-slide');
const thumbs = document.querySelectorAll('.pd-thumb-btn');
const totalSlides = slides.length;
const counterEl = document.getElementById('current-slide-num');

function selectSlide(index) {
    if (index < 0 || index >= totalSlides) return;

    // Pause video in previous slide if active
    const prevSlide = slides[currentSlideIndex];
    if (prevSlide) {
        const vid = prevSlide.querySelector('video');
        if (vid) vid.pause();
    }

    currentSlideIndex = index;

    // Update slides
    slides.forEach((s, idx) => {
        s.classList.toggle('active', idx === currentSlideIndex);
    });

    // Update thumbnails
    thumbs.forEach((t, idx) => {
        t.classList.toggle('active', idx === currentSlideIndex);
        if (idx === currentSlideIndex) {
            t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    });

    // Update counter
    if (counterEl) {
        counterEl.textContent = currentSlideIndex + 1;
    }
}

function changeSlide(direction) {
    if (totalSlides <= 1) return;
    let nextIndex = currentSlideIndex + direction;
    if (nextIndex < 0) nextIndex = totalSlides - 1;
    if (nextIndex >= totalSlides) nextIndex = 0;
    selectSlide(nextIndex);
}

// Mobile swipe detection
const viewport = document.getElementById('pd-carousel-viewport');
if (viewport && totalSlides > 1) {
    let touchStartX = 0;
    let touchStartY = 0;
    let touchEndX = 0;
    let touchEndY = 0;

    viewport.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
        touchStartY = e.changedTouches[0].screenY;
    }, { passive: true });

    viewport.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        touchEndY = e.changedTouches[0].screenY;
        handleSwipe();
    }, { passive: true });

    function handleSwipe() {
        const diffX = touchEndX - touchStartX;
        const diffY = touchEndY - touchStartY;
        // Check if swipe is horizontal and prominent
        if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
            if (diffX < 0) {
                changeSlide(1); // Swipe left -> next
            } else {
                changeSlide(-1); // Swipe right -> prev
            }
        }
    }

    // Keyboard navigation when carousel is focused
    const carouselEl = document.getElementById('pd-carousel');
    if (carouselEl) {
        carouselEl.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') changeSlide(-1);
            if (e.key === 'ArrowRight') changeSlide(1);
        });
    }
}

// ─── QUANTITY & CART ─────────────────────────────────────────────────────────
const qtyInput = document.getElementById('qty-input');
const buyNowBtn = document.getElementById('btn-buy-now');

if (qtyInput) {
    document.getElementById('qty-minus').addEventListener('click', () => {
        if (parseInt(qtyInput.value) > 1) qtyInput.value = parseInt(qtyInput.value) - 1;
        updateBuyLink();
    });
    document.getElementById('qty-plus').addEventListener('click', () => {
        const maxVal = parseInt(qtyInput.getAttribute('max')) || 999;
        if (parseInt(qtyInput.value) < maxVal) {
            qtyInput.value = parseInt(qtyInput.value) + 1;
            updateBuyLink();
        }
    });
    qtyInput.addEventListener('change', updateBuyLink);
}

function updateBuyLink() {
    if (!buyNowBtn || !qtyInput) return;
    const base = '{{ route("checkout.barang", $product->id) }}';
    buyNowBtn.href = base + '?qty=' + qtyInput.value;
}

function addToCart() {
    const qty = qtyInput ? parseInt(qtyInput.value) : 1;
    const btn = document.getElementById('btn-add-cart');
    const origHTML = btn.innerHTML;
    btn.disabled = true; btn.style.opacity = '0.6';
    const fd = new FormData();
    fd.append('_token', '{{ csrf_token() }}');
    fd.append('qty', qty);
    fetch('{{ route("cart.add", $product->id) }}', {
        method: 'POST', headers: {'Accept': 'application/json'}, body: fd
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            let badge = document.querySelector('.cart-badge');
            if (!badge) { badge = document.createElement('span'); badge.className = 'cart-badge'; document.querySelector('.hdr-cart')?.appendChild(badge); }
            if (badge) badge.textContent = data.cart_count;
            btn.innerHTML = '✓ Ditambahkan!';
            btn.style.background = 'rgba(22,163,74,.15)';
            setTimeout(() => { btn.innerHTML = origHTML; btn.style.background = ''; btn.disabled = false; btn.style.opacity = '1'; }, 2200);
        }
    }).catch(() => { btn.disabled = false; btn.style.opacity = '1'; });
}

function switchPdTab(e, tabId) {
    document.querySelectorAll('.pd-tab-pane').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.pd-tab').forEach(el => el.classList.remove('active'));
    const targetPane = document.getElementById('pd-tab-' + tabId);
    if (targetPane) targetPane.style.display = 'block';
    if (e && e.currentTarget) {
        e.currentTarget.classList.add('active');
    } else {
        const tabBtns = document.querySelectorAll('.pd-tab');
        tabBtns.forEach(btn => {
            if (btn.getAttribute('onclick') && btn.getAttribute('onclick').includes("'" + tabId + "'")) {
                btn.classList.add('active');
            }
        });
    }
}

function openReviewTab() {
    switchPdTab(null, 'review');
    const tabEl = document.getElementById('pd-tab-review');
    if (tabEl) {
        tabEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function toggleReviewForm() {
    const card = document.getElementById('review-form-card');
    if (!card) return;
    const isHidden = card.style.display === 'none' || !card.style.display;
    card.style.display = isHidden ? 'block' : 'none';
    if (isHidden) {
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        const nameInput = card.querySelector('input[name="customer_name"]');
        if (nameInput) nameInput.focus();
    }
}

let selectedRating = 5;
const ratingLabels = {
    1: '1 / 5 - Sangat Buruk',
    2: '2 / 5 - Kurang Memuaskan',
    3: '3 / 5 - Cukup Baik',
    4: '4 / 5 - Memuaskan',
    5: '5 / 5 - Sangat Puas'
};

function updateStarDisplay(val) {
    const buttons = document.querySelectorAll('.pd-star-btn');
    buttons.forEach((btn) => {
        const btnVal = parseInt(btn.getAttribute('data-val'));
        if (btnVal <= val) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });
    const label = document.getElementById('star-label-text');
    if (label) {
        label.textContent = ratingLabels[val] || (val + ' / 5');
    }
}

function setReviewRating(rating) {
    selectedRating = rating;
    document.getElementById('review-rating-input').value = rating;
    updateStarDisplay(rating);
}

function hoverReviewRating(rating) {
    updateStarDisplay(rating);
}

function resetReviewHover() {
    updateStarDisplay(selectedRating);
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
}

function handleReviewSubmit(e) {
    e.preventDefault();
    const form = document.getElementById('product-review-form');
    const submitBtn = document.getElementById('btn-submit-review');
    const origText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Mengirim...';

    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(res => {
        if (!res.ok) {
            return res.json().then(errData => { throw errData; });
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            // Update summary score & count
            const scoreNum = document.getElementById('pd-score-num');
            if (scoreNum) scoreNum.textContent = Number(data.average_rating).toFixed(1);

            const summaryCount = document.getElementById('pd-summary-count');
            if (summaryCount) summaryCount.textContent = `Berdasarkan ${data.review_count} ulasan pembeli`;

            // Update tab badge count
            const tabCount = document.getElementById('pd-tab-review-count');
            if (tabCount) tabCount.textContent = data.review_count;

            // Update stars in summary
            const starsContainer = document.getElementById('pd-summary-stars');
            if (starsContainer) {
                let starsHtml = '';
                const rounded = Math.round(data.average_rating);
                for (let i = 1; i <= 5; i++) {
                    const fill = i <= rounded ? '#f59e0b' : '#e2e8f0';
                    starsHtml += `<svg width="22" height="22" viewBox="0 0 24 24" fill="${fill}"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>`;
                }
                starsContainer.innerHTML = starsHtml;
            }

            // Update header review count and stars
            const headerCount = document.getElementById('pd-header-review-count');
            if (headerCount) headerCount.textContent = Number(data.review_count).toLocaleString('id-ID');

            const headerRatingNum = document.getElementById('pd-header-rating-num');
            if (headerRatingNum) headerRatingNum.textContent = Number(data.average_rating).toFixed(1);

            const headerStars = document.getElementById('pd-header-stars');
            if (headerStars) {
                let hStarsHtml = '';
                const rounded = Math.round(data.average_rating);
                for (let i = 1; i <= 5; i++) {
                    const fill = i <= rounded ? '#f59e0b' : '#e2e8f0';
                    hStarsHtml += `<svg width="15" height="15" viewBox="0 0 24 24" fill="${fill}"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>`;
                }
                headerStars.innerHTML = hStarsHtml;
            }

            // Hide empty state if visible
            const noRevBox = document.getElementById('no-review-box');
            if (noRevBox) noRevBox.style.display = 'none';

            // Show alert message
            const ajaxAlert = document.getElementById('review-ajax-alert');
            if (ajaxAlert) {
                ajaxAlert.querySelector('.alert-msg').textContent = data.message || 'Penilaian dan ulasan Anda berhasil disimpan!';
                ajaxAlert.style.display = 'flex';
            }

            // Prepend new review card
            const rev = data.review;
            const revList = document.getElementById('reviews-list');
            if (revList) {
                revList.style.display = 'block';
                let revStars = '';
                for (let i = 1; i <= 5; i++) {
                    const fill = i <= rev.rating ? '#f59e0b' : '#e2e8f0';
                    revStars += `<svg width="14" height="14" viewBox="0 0 24 24" fill="${fill}"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>`;
                }
                const commentHtml = rev.comment ? `<div class="pd-review-comment">${escapeHtml(rev.comment)}</div>` : '';
                const initial = rev.customer_name ? rev.customer_name.charAt(0).toUpperCase() : 'U';
                const newRevCard = document.createElement('div');
                newRevCard.className = 'pd-review-item';
                newRevCard.style.animation = 'fadeIn .4s ease';
                newRevCard.innerHTML = `
                    <div class="pd-review-header">
                        <div class="pd-review-user">
                            <div class="pd-user-avatar">${initial}</div>
                            <div>
                                <div class="pd-user-name">
                                    ${escapeHtml(rev.customer_name)}
                                    <span class="pd-verified-badge">✓ Pembeli</span>
                                </div>
                                <div class="pd-score-stars" style="margin:2px 0;">${revStars}</div>
                            </div>
                        </div>
                        <div class="pd-review-date">${rev.created_at || 'Baru saja'}</div>
                    </div>
                    ${commentHtml}
                `;
                revList.insertBefore(newRevCard, revList.firstChild);
            }

            // Reset form and close it
            form.reset();
            setReviewRating(5);
            toggleReviewForm();
        } else {
            alert('Gagal mengirim ulasan. Silakan periksa kembali input Anda.');
        }
    })
    .catch(err => {
        console.error(err);
        let msg = 'Gagal mengirim ulasan.';
        if (err && err.errors) {
            msg = Object.values(err.errors).flat().join('\n');
        } else if (err && err.message) {
            msg = err.message;
        }
        alert(msg);
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = origText;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    if (window.location.hash === '#pd-tab-review' || window.location.hash === '#review') {
        openReviewTab();
    }
});

window.addEventListener('scroll', () => {
    document.getElementById('site-header')?.classList.toggle('scrolled', window.scrollY > 10);
});
</script>

@endsection

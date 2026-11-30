{{-- Header checkout (form, sukses, gagal). Param: $pageTitle --}}
<header class="shopee-checkout-header">
    <div class="container-wide shopee-hdr-inner">
        <div class="shopee-hdr-left">
            <a href="{{ route('home') }}" class="shopee-hdr-brand">
                <img src="{{ site_logo_url() }}" alt="{{ site_brand_title() }}" class="shopee-hdr-logo">
                <div class="shopee-hdr-title-wrap">
                    <span class="shopee-brand-name">{{ site_brand_title() }}</span>
                    <span class="shopee-brand-tag">{{ site_brand_sub() }}</span>
                </div>
            </a>
            <div class="shopee-hdr-divider"></div>
            <h1 class="shopee-checkout-badge">{{ $pageTitle ?? 'Checkout' }}</h1>
        </div>

        <div class="shopee-hdr-right">
            @php $waNum = setting('whatsapp_number'); @endphp
        @if($waNum)
            <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="shopee-hdr-help">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.8"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><line x1="12" y1="17" x2="12.01" y2="17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <span>Bantuan Admin</span>
            </a>
        @endif
            <div class="shopee-secure-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>100% Aman</span>
            </div>
        </div>
    </div>
</header>

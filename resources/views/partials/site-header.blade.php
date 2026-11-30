{{-- ═══════════════════ SITE HEADER ═══════════════════ --}}
<header class="site-header" id="site-header">
    <div class="hdr-inner">

        {{-- Logo / Brand --}}
        <a href="{{ route('home') }}" class="brand">
            <div class="brand-logo">
                <img src="{{ site_logo_url() }}" alt="{{ site_brand_title() }}">
            </div>
            <div class="brand-text">
                <span class="brand-title">{{ site_brand_title() }}</span>
                <span class="brand-sub">{{ site_brand_sub() }}</span>
            </div>
        </a>

        {{-- Navigation --}}
        <nav class="main-nav" id="main-nav">
            <a href="{{ route('home') }}" id="nav-beranda" class="{{ ($activeNav ?? '') === 'home' ? 'active' : '' }}">Home</a>
            <a href="{{ route('produk.index') }}" class="{{ ($activeNav ?? '') === 'produk' ? 'active' : '' }}">Barang</a>
            <a href="{{ route('jasa.index') }}" class="{{ ($activeNav ?? '') === 'jasa' ? 'active' : '' }}">Jasa</a>
            <a href="{{ route('home') }}#tentang-kami" id="nav-tentang">Tentang</a>
            <a href="{{ route('home') }}#kontak" id="nav-kontak">Kontak</a>

            {{-- Auth links inside mobile navigation drawer --}}
            <div class="mobile-nav-auth">
                @auth
                    <a href="{{ route('customer.profile') }}" class="mobile-auth-btn mobile-user-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>Akun Saya ({{ Auth::user()->name }})</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="mobile-logout-form">
                        @csrf
                        <button type="submit" class="mobile-auth-btn mobile-logout-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mobile-auth-btn mobile-login-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        <span>Masuk</span>
                    </a>
                    <a href="{{ route('register') }}" class="mobile-auth-btn mobile-reg-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        <span>Daftar</span>
                    </a>
                @endauth
            </div>
        </nav>

        {{-- Right Controls --}}
        <div class="hdr-right">
            @if(!empty($showSearch))
                <form class="hdr-search" action="{{ $searchAction ?? route('produk.index') }}" method="GET" id="hdr-search-form">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="2"/><path d="M16 16L21 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ $searchPlaceholder ?? 'Cari barang atau jasa…' }}" autocomplete="off">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                </form>
            @endif

            <a href="{{ route('cart.view') }}" class="hdr-cart {{ ($activeNav ?? '') === 'cart' ? 'active' : '' }}" aria-label="Keranjang">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 4H5L7.2 15.2C7.4 16.2 8.3 17 9.3 17H17.5C18.4 17 19.2 16.4 19.5 15.5L21 9H6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9.5" cy="20" r="1.2" fill="currentColor"/><circle cx="17.5" cy="20" r="1.2" fill="currentColor"/></svg>
                @php $cartCount = array_sum(session('cart', [])); @endphp
                @if($cartCount > 0)
                    <span class="cart-badge">{{ $cartCount }}</span>
                @endif
            </a>

            {{-- Desktop Auth Buttons --}}
            <div class="hdr-auth-group">
                @auth
                    <a href="{{ route('customer.profile') }}" class="hdr-btn-user" title="Akun Saya">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>Akun Saya</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="hdr-logout-form">
                        @csrf
                        <button type="submit" class="hdr-btn-logout" title="Keluar dari akun">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hdr-btn-login" title="Masuk ke Akun">
                        <span>Masuk</span>
                    </a>
                    <a href="{{ route('register') }}" class="hdr-btn-register" title="Daftar Akun Baru">
                        <span>Daftar</span>
                    </a>
                @endauth
            </div>

            <button class="hdr-hamburger" id="hdr-hamburger" aria-label="Menu" onclick="toggleMobileNav()">
                <span></span><span></span><span></span>
            </button>
        </div>

    </div>
</header>

<footer class="site-footer-new">
    <div class="container-wide">
        <div class="footer-grid">

            <div class="footer-brand-col">
                <div class="footer-brand">
                    <img src="{{ site_logo_url() }}" alt="{{ site_brand_title() }}">
                    <span>{{ setting('footer_brand_name') ?: site_brand_title() }}</span>
                </div>
                <p>{{ setting('footer_description') ?: 'Koperasi Keluarga Alumni Resimen Mahasiswa UGM. Menyediakan atribut resmi, perlengkapan lapangan, merchandise, serta berbagai layanan terpercaya.' }}</p>
            </div>

            <div class="footer-nav-col">
                <h4>Etalase</h4>
                <a href="{{ route('produk.index') }}">Etalase Barang</a>
                <a href="{{ route('jasa.index') }}">Etalase Jasa</a>
                <a href="{{ route('home') }}#kategori">Kategori</a>
                <a href="{{ route('cart.view') }}">Keranjang Belanja</a>
            </div>

            <div class="footer-nav-col">
                <h4>Bantuan &amp; Kontak</h4>
                <a href="{{ route('home') }}#tentang-kami">Tentang Kami</a>
                @php $waNum = setting('whatsapp_number'); @endphp
                @if($waNum)
                <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener">WhatsApp: +{{ $waNum }}</a>
                @endif
                @php $footEmail = setting('footer_email'); @endphp
                @if($footEmail)
                <a href="mailto:{{ $footEmail }}">{{ $footEmail }}</a>
                @endif
                @auth
                <a href="{{ route('customer.profile') }}">Akun Saya (Profil)</a>
                @else
                <a href="{{ route('login') }}">Masuk / Daftar Akun</a>
                @endauth
                <a href="{{ route('jasa.index') }}">Konsultasi Jasa</a>
            </div>

        </div>

        <div class="footer-bottom">
            <span>{{ setting('footer_copyright') ?: 'Hak Cipta Koperasi KAMENWAGAMA. All rights reserved.' }}</span>
        </div>
    </div>
</footer>

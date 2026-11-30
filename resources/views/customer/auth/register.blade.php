@extends('layouts.app')

@section('title', 'Daftar Akun Baru - Koperasi KAMENWAGAMA')

@section('content')
<div class="auth-page-wrap">
    {{-- Minimal top bar --}}
    <header class="auth-top-nav">
        <a href="{{ route('home') }}" class="auth-brand">
            <div class="brand-logo">
                <img src="{{ site_logo_url() }}" alt="{{ site_brand_title() }}">
            </div>
            <div class="brand-text">
                <span class="brand-title">{{ site_brand_title() }}</span>
                <span class="brand-sub">{{ site_brand_sub() }}</span>
            </div>
        </a>
        <a href="{{ route('home') }}" class="auth-back-link">
            &larr; Kembali ke Beranda
        </a>
    </header>

    <main class="auth-container auth-container-wide">
        <div class="auth-card">
            {{-- Header Card --}}
            <div class="auth-card-header">
                <div class="auth-badge">
                    <span class="badge-dot">●</span>
                    <span>Registrasi Customer</span>
                </div>
                <h1 class="auth-title">Daftar Akun Baru</h1>
                <p class="auth-desc">Bergabunglah dengan Koperasi Keluarga Alumni Resimen Mahasiswa UGM untuk kemudahan berbelanja merchandise dan pemesanan layanan.</p>
            </div>

            {{-- Error Alerts --}}
            @if($errors->any())
                <div class="auth-alert alert-danger">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="12" y1="16" x2="12.01" y2="16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    <div class="alert-content">
                        <strong>Perhatian:</strong>
                        <ul class="alert-list">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Form Register --}}
            <form action="{{ route('register.submit') }}" method="POST" class="auth-form" novalidate>
                @csrf

                <div class="auth-form-grid-2">
                    <div class="auth-form-group">
                        <label for="name" class="auth-label">Nama Lengkap <span class="req">*</span></label>
                        <div class="auth-input-wrap">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Mochammad Ilyas" required autofocus class="auth-input @error('name') is-invalid @enderror">
                        </div>
                    </div>

                    <div class="auth-form-group">
                        <label for="email" class="auth-label">Alamat Email <span class="req">*</span></label>
                        <div class="auth-input-wrap">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required class="auth-input @error('email') is-invalid @enderror">
                        </div>
                    </div>
                </div>

                <div class="auth-form-group">
                    <label for="phone" class="auth-label">Nomor WhatsApp / Telepon <span class="opt">(Opsional untuk konfirmasi pesanan)</span></label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 081234567890" class="auth-input @error('phone') is-invalid @enderror">
                    </div>
                </div>

                <div class="auth-form-group">
                    <label for="address" class="auth-label">Alamat Pengiriman Utama <span class="opt">(Opsional, dapat diisi nanti)</span></label>
                    <textarea id="address" name="address" rows="2" placeholder="Nama Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten, Kode Pos" class="auth-textarea @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                </div>

                <div class="auth-form-grid-2">
                    <div class="auth-form-group">
                        <label for="password" class="auth-label">Kata Sandi <span class="req">* (Min. 8 karakter)</span></label>
                        <div class="auth-input-wrap">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required class="auth-input @error('password') is-invalid @enderror">
                            <button type="button" class="auth-toggle-pwd" onclick="togglePasswordVisibility('password', this)" aria-label="Lihat kata sandi">
                                <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="auth-form-group">
                        <label for="password_confirmation" class="auth-label">Konfirmasi Kata Sandi <span class="req">*</span></label>
                        <div class="auth-input-wrap">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required class="auth-input">
                            <button type="button" class="auth-toggle-pwd" onclick="togglePasswordVisibility('password_confirmation', this)" aria-label="Lihat konfirmasi kata sandi">
                                <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-auth-primary">
                    <span>Daftar Akun Sekarang &rarr;</span>
                </button>
            </form>

            <div class="auth-card-footer">
                <p>Sudah memiliki akun? <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a></p>
            </div>
        </div>
    </main>
</div>

<script>
function togglePasswordVisibility(fieldId, btn) {
    var field = document.getElementById(fieldId);
    if (!field) return;
    var isOpen = field.type === 'text';
    field.type = isOpen ? 'password' : 'text';
    btn.querySelector('.eye-open').style.display = isOpen ? 'block' : 'none';
    btn.querySelector('.eye-closed').style.display = isOpen ? 'none' : 'block';
}
</script>
@endsection

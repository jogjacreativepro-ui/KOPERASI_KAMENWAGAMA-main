@extends('layouts.app')

@section('title', 'Masuk ke Akun Customer - Koperasi KAMENWAGAMA')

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

    <main class="auth-container">
        <div class="auth-card">
            {{-- Header Card --}}
            <div class="auth-card-header">
                <div class="auth-badge">
                    <span class="badge-dot">●</span>
                    <span>Area Customer</span>
                </div>
                <h1 class="auth-title">Masuk ke Akun</h1>
                <p class="auth-desc">Silakan masukkan email dan kata sandi Anda untuk mengakses profil dan memantau riwayat pesanan.</p>
            </div>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="auth-alert alert-success">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="auth-alert alert-danger">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="12" y1="16" x2="12.01" y2="16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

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

            {{-- Form Login --}}
            <form action="{{ route('login.submit') }}" method="POST" class="auth-form" novalidate>
                @csrf

                <div class="auth-form-group">
                    <label for="email" class="auth-label">Alamat Email <span class="req">*</span></label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus class="auth-input @error('email') is-invalid @enderror">
                    </div>
                </div>

                <div class="auth-form-group">
                    <div class="auth-label-row">
                        <label for="password" class="auth-label">Kata Sandi <span class="req">*</span></label>
                    </div>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi Anda" required class="auth-input @error('password') is-invalid @enderror">
                        <button type="button" class="auth-toggle-pwd" onclick="togglePasswordVisibility('password', this)" aria-label="Lihat kata sandi">
                            <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                </div>

                <div class="auth-form-row">
                    <label class="auth-checkbox-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} class="auth-checkbox">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="btn-auth-primary">
                    <span>Masuk ke Akun &rarr;</span>
                </button>
            </form>

            <div class="auth-card-footer">
                <p>Belum memiliki akun? <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a></p>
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

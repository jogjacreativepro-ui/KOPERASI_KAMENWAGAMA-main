@extends('layouts.app')

@section('title', 'Profil Saya - Koperasi KAMENWAGAMA')

@section('content')

@include('partials.site-header', ['activeNav' => 'profile', 'showSearch' => false])

{{-- ═══════════════════ MAIN PROFILE CONTENT ═══════════════════ --}}

{{-- ═══════════════════ MAIN PROFILE CONTENT ═══════════════════ --}}
<main class="profile-page-wrap">
    <div class="container-wide">

        {{-- Breadcrumb --}}
        <div class="profile-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="bc-sep">&rsaquo;</span>
            <span class="bc-cur">Akun Saya</span>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="auth-alert alert-success profile-flash">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('password_success'))
            <div class="auth-alert alert-success profile-flash">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ session('password_success') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="auth-alert alert-info profile-flash" style="background:#eff6ff;color:#1e40af;border:1px solid #bfdbfe;border-radius:10px;padding:12px 16px;display:flex;align-items:center;gap:12px;margin-bottom:20px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        @if(session('verification_sent'))
            <div class="auth-alert alert-success profile-flash">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ session('verification_sent') }}</span>
            </div>
        @endif


        @if($errors->any())
            <div class="auth-alert alert-danger profile-flash">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="12" y1="16" x2="12.01" y2="16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <div class="alert-content">
                    <strong>Terdapat kesalahan pada formulir:</strong>
                    <ul class="alert-list">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Profile User Hero Card --}}
        <div class="profile-hero-card">
            <div class="profile-avatar-wrap">
                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>

            <div class="profile-hero-info">
                <div class="profile-hero-badges">
                    <span class="role-badge">Anggota Customer</span>
                    @if($user->isAdmin())
                        <span class="admin-badge">Administrator</span>
                    @endif
                </div>
                <h1 class="profile-name">{{ $user->name }}</h1>
                <div class="profile-meta-list">
                    <span class="meta-item">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        {{ $user->email }}
                    </span>
                    @if($user->phone)
                        <span class="meta-item">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            {{ $user->phone }}
                        </span>
                    @endif
                    <span class="meta-item">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Bergabung sejak {{ $user->created_at->format('d M Y') }}
                    </span>
                </div>
            </div>

            <div class="profile-hero-stats">
                <div class="stat-pill">
                    <span class="stat-val">{{ $orders->total() }}</span>
                    <span class="stat-lbl">Total Pesanan</span>
                </div>
                <div class="stat-pill highlight">
                    <span class="stat-val">{{ $orders->where('status', 'paid')->count() }}</span>
                    <span class="stat-lbl">Pesanan Lunas</span>
                </div>
            </div>
        </div>

        {{-- Profile Content Grid: Left Edit Forms, Right Orders --}}
        <div class="profile-grid">
            
            {{-- Column 1: Edit Profile & Password --}}
            <div class="profile-col-edit">
                
                {{-- Card: Data Diri & Alamat --}}
                <div class="profile-card">
                    <div class="profile-card-head">
                        <div class="card-head-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <div>
                            <h2 class="card-head-title">Data Diri &amp; Alamat Pengiriman</h2>
                            <p class="card-head-sub">Data ini akan otomatis digunakan saat Anda melakukan checkout pesanan.</p>
                        </div>
                    </div>

                    <form action="{{ route('customer.profile.update') }}" method="POST" class="profile-form">
                        @csrf
                        @method('PUT')

                        <div class="profile-form-group">
                            <label for="name" class="profile-label">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="profile-input @error('name') is-invalid @enderror">
                        </div>

                        <div class="profile-form-group">
                            <label for="email" class="profile-label">Alamat Email <span class="req">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="profile-input @error('email') is-invalid @enderror">
                        </div>

                        <div class="profile-form-group">
                            <label for="phone" class="profile-label">Nomor WhatsApp / Telepon <span class="opt">(Aktif)</span></label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" class="profile-input @error('phone') is-invalid @enderror">
                        </div>

                        <div class="profile-form-group">
                            <label for="address" class="profile-label">Alamat Lengkap Pengiriman</label>
                            <textarea id="address" name="address" rows="3" placeholder="Nama Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten, Kode Pos" class="profile-textarea @error('address') is-invalid @enderror">{{ old('address', $user->address) }}</textarea>
                            <span class="field-hint">Alamat ini akan otomatis terisi saat Anda berbelanja barang di katalog.</span>
                        </div>

                        <button type="submit" class="btn-profile-primary">
                            <span>Simpan Perubahan Data Diri</span>
                        </button>
                    </form>
                </div>

                {{-- Card: Keamanan & Kata Sandi --}}
                <div class="profile-card">
                    <div class="profile-card-head">
                        <div class="card-head-icon warning">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <div>
                            <h2 class="card-head-title">Ubah Kata Sandi</h2>
                            <p class="card-head-sub">Pastikan kata sandi Anda kuat untuk mengamankan akun.</p>
                        </div>
                    </div>

                    <form action="{{ route('customer.password.update') }}" method="POST" class="profile-form">
                        @csrf
                        @method('PUT')

                        <div class="profile-form-group">
                            <label for="current_password" class="profile-label">Kata Sandi Saat Ini <span class="req">*</span></label>
                            <input type="password" id="current_password" name="current_password" required placeholder="Masukkan kata sandi lama Anda" class="profile-input @error('current_password') is-invalid @enderror">
                        </div>

                        <div class="profile-form-group">
                            <label for="password" class="profile-label">Kata Sandi Baru <span class="req">* (Min. 8 karakter)</span></label>
                            <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter baru" class="profile-input @error('password') is-invalid @enderror">
                        </div>

                        <div class="profile-form-group">
                            <label for="password_confirmation" class="profile-label">Konfirmasi Kata Sandi Baru <span class="req">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi baru" class="profile-input">
                        </div>

                        <button type="submit" class="btn-profile-outline">
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </form>
                </div>

            </div>

            {{-- Column 2: Order History --}}
            <div class="profile-col-orders">
                <div class="profile-card">
                    <div class="profile-card-head">
                        <div class="card-head-icon orders">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        </div>
                        <div>
                            <h2 class="card-head-title">Riwayat Pesanan Saya</h2>
                            <p class="card-head-sub">Daftar transaksi barang dan pesanan jasa yang pernah Anda buat.</p>
                        </div>
                    </div>

                    @if($orders->isEmpty())
                        <div class="profile-empty-orders">
                            <div class="empty-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 4H5L7.2 15.2C7.4 16.2 8.3 17 9.3 17H17.5C18.4 17 19.2 16.4 19.5 15.5L21 9H6"/><circle cx="9.5" cy="20" r="1.2"/><circle cx="17.5" cy="20" r="1.2"/></svg>
                            </div>
                            <h3>Belum Ada Pesanan</h3>
                            <p>Anda belum pernah melakukan pemesanan di Koperasi KAMENWAGAMA.</p>
                            <div class="empty-actions">
                                <a href="{{ route('produk.index') }}" class="btn-profile-primary">Belanja Sekarang &rarr;</a>
                            </div>
                        </div>
                    @else
                        <div class="profile-orders-list">
                            @foreach($orders as $ord)
                                <div class="profile-order-item">
                                    <div class="order-item-head">
                                        <div class="order-id-group">
                                            <strong class="order-code">{{ $ord->order_code }}</strong>
                                            <span class="order-date">{{ $ord->created_at->format('d M Y, H:i') }} WIB</span>
                                        </div>
                                        <div class="order-status-badge status-{{ $ord->status }}">
                                            @if($ord->status === 'paid')
                                                <span class="badge-dot green">●</span> Lunas (Disiapkan)
                                            @elseif($ord->status === 'diproses')
                                                <span class="badge-dot blue">●</span> Sedang Diproses
                                            @elseif($ord->status === 'dikirim')
                                                <span class="badge-dot purple">🚚</span> Dalam Pengiriman
                                            @elseif($ord->status === 'selesai')
                                                <span class="badge-dot green">✓</span> Selesai
                                            @elseif($ord->status === 'pending')
                                                <span class="badge-dot yellow">●</span> Menunggu Pembayaran
                                            @elseif($ord->status === 'cancelled' || $ord->status === 'canceled')
                                                <span class="badge-dot gray">●</span> Dibatalkan
                                            @elseif($ord->status === 'failed')
                                                <span class="badge-dot red">●</span> Gagal
                                            @else
                                                <span class="badge-dot">●</span> {{ ucfirst($ord->status) }}
                                            @endif
                                        </div>
                                    </div>

                                    <div class="order-item-body">
                                        <div class="order-items-preview">
                                            @foreach($ord->items->take(2) as $item)
                                                <div class="order-prod-row">
                                                    <span class="prod-badge">{{ strtoupper($item->item_type) }}</span>
                                                    <span class="prod-name">{{ $item->item_name }}</span>
                                                    <span class="prod-qty">x{{ $item->qty }}</span>
                                                </div>
                                            @endforeach
                                            @if($ord->items->count() > 2)
                                                <span class="more-items">+ {{ $ord->items->count() - 2 }} barang lainnya</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="order-item-foot">
                                        <div class="order-total-group">
                                            <span class="lbl-total">Total:</span>
                                            <strong class="val-total">Rp{{ number_format($ord->total_amount, 0, ',', '.') }}</strong>
                                        </div>
                                        <div class="order-actions">
                                            <a href="{{ route('customer.orders.invoice', $ord->id) }}" class="btn-order-invoice" target="_blank" title="Lihat dan Cetak Invoice Resmi">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                                <span>Faktur / Invoice</span>
                                            </a>
                                            <a href="{{ route('checkout.success', $ord->id) }}" class="btn-order-receipt" target="_blank" title="Lihat Status & Rincian Pesanan">
                                                <span>Rincian &rarr;</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        @if($orders->hasPages())
                            <div class="profile-pagination">
                                {{ $orders->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>

        </div>

    </div>
</main>
@endsection

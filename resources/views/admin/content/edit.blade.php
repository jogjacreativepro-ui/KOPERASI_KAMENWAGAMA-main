@extends('layouts.admin')

@section('title', 'Kelola Konten Halaman - Koperasi KAM UGM')

@section('content')
<style>
    /* â”€â”€ Modal Overlay â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }
    .modal-overlay.is-open {
        display: flex;
    }
    .modal-box {
        background: #fff;
        border-radius: 16px;
        width: 100%;
        max-width: 680px;
        max-height: 88vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        display: flex;
        flex-direction: column;
    }
    .modal-header {
        background: #075B3A;
        border-radius: 14px 14px 0 0;
        padding: 16px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .modal-header h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #fff;
    }
    .modal-header p {
        margin: 3px 0 0;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.8);
    }
    .modal-close-btn {
        background: rgba(255,255,255,0.15);
        border: none;
        border-radius: 8px;
        color: #fff;
        width: 32px;
        height: 32px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.15s;
    }
    .modal-close-btn:hover { background: rgba(255,255,255,0.28); }
    .modal-body {
        padding: 22px 24px 28px;
    }
    .modal-footer {
        padding: 14px 24px 20px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        border-top: 1px solid #f1f5f9;
        flex-shrink: 0;
        position: sticky;
        bottom: 0;
        background: #fff;
    }

    /* â”€â”€ Form inside modal â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    .modal-body .form-group { margin-bottom: 16px; }
    .modal-body .form-group:last-child { margin-bottom: 0; }
    .modal-body label {
        display: block;
        font-size: 13.5px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 6px;
    }
    .modal-body input[type="text"],
    .modal-body textarea {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 14px;
        color: #1e293b;
        background: #fff;
        box-sizing: border-box;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .modal-body input[type="text"]:focus,
    .modal-body textarea:focus {
        border-color: #10b981;
        outline: none;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .modal-section-divider {
        font-size: 12px;
        font-weight: 700;
        color: #075B3A;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding-bottom: 7px;
        margin: 18px 0 14px;
        border-bottom: 1.5px dashed #e2e8f0;
    }
    .logo-preview-bar {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        background: #075B3A;
        padding: 12px 20px;
        border-radius: 10px;
        border: 1px solid rgba(255,255,255,0.15);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        margin-bottom: 8px;
    }
    .btn-save-content {
        background: #075B3A;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        padding: 10px 22px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.18s, transform 0.1s;
    }
    .btn-save-content:hover { background: #05482e; }
    .btn-save-content:active { transform: translateY(1px); }
    .btn-cancel-modal {
        background: #f1f5f9;
        color: #475569;
        font-size: 14px;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: background 0.15s;
    }
    .btn-cancel-modal:hover { background: #e2e8f0; }

    @media (max-width: 640px) {
        .modal-overlay.is-open {
            align-items: flex-end;
            padding: 0;
        }
        .modal-box {
            max-width: 100%;
            border-radius: 16px 16px 0 0;
            max-height: 92vh;
        }
        .modal-header {
            border-radius: 16px 16px 0 0;
            padding: 14px 18px;
        }
        .modal-body {
            padding: 16px 18px 24px;
        }
        .modal-footer {
            padding: 12px 18px 20px;
            flex-direction: column;
            gap: 8px;
        }
        .btn-save-content,
        .btn-cancel-modal {
            width: 100%;
            justify-content: center;
            min-height: 42px;
        }
        .logo-preview-bar {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            width: 100%;
        }
    }
</style>

<div class="container admin-wrap">
    @if (session('status'))
        <div class="status-flash">{{ session('status') }}</div>
    @endif
    @if (session('success'))
        <div class="status-flash">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="status-flash" style="background:#fee2e2; color:#b91c1c; border-color:#fca5a5;">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="status-flash" style="background:#fee2e2; color:#b91c1c; border-color:#fca5a5;">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-header">
        <h2 style="margin:0;">Kelola Konten Halaman</h2>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Seksi</th>
                <th>Deskripsi</th>
                <th>Jumlah Field</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td data-label="No">1</td>
                <td data-label="Nama Seksi">Informasi Halaman</td>
                <td data-label="Deskripsi">Logo, brand, dan hero banner utama website</td>
                <td data-label="Jumlah Field">6</td>
                <td data-label="Aksi">
                    <button type="button" class="action-link edit" onclick="openModal('modal-informasi-halaman')">Edit</button>
                </td>
            </tr>
            <tr>
                <td data-label="No">2</td>
                <td data-label="Nama Seksi">Tentang Kami</td>
                <td data-label="Deskripsi">Profil, deskripsi, dan paragraf koperasi</td>
                <td data-label="Jumlah Field">4</td>
                <td data-label="Aksi">
                    <button type="button" class="action-link edit" onclick="openModal('modal-tentang-kami')">Edit</button>
                </td>
            </tr>
            <tr>
                <td data-label="No">3</td>
                <td data-label="Nama Seksi">Kontak</td>
                <td data-label="Deskripsi">Informasi kontak, WhatsApp, dan pengiriman</td>
                <td data-label="Jumlah Field">6</td>
                <td data-label="Aksi">
                    <button type="button" class="action-link edit" onclick="openModal('modal-kontak')">Edit</button>
                </td>
            </tr>
            <tr>
                <td data-label="No">4</td>
                <td data-label="Nama Seksi">Informasi Lainnya</td>
                <td data-label="Deskripsi">Brand footer, deskripsi, dan teks copyright</td>
                <td data-label="Jumlah Field">3</td>
                <td data-label="Aksi">
                    <button type="button" class="action-link edit" onclick="openModal('modal-informasi-lainnya')">Edit</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

{{-- â”€â”€ MODAL 1: Informasi Halaman â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ --}}
<div class="modal-overlay" id="modal-informasi-halaman" onclick="closeModalOnBackdrop(event, 'modal-informasi-halaman')">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h3>Informasi Halaman</h3>
                <p>Logo, brand, dan hero banner utama website</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeModal('modal-informasi-halaman')" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="_section" value="informasi-halaman">
            <div class="modal-body">
                <div class="modal-section-divider">Logo &amp; Identitas Brand</div>
                <p style="font-size:13px; color:#64748b; margin-top:-6px; margin-bottom:16px;">
                    Atur logo dan teks nama koperasi yang tampil di navbar header, footer, checkout, login, dan invoice.
                </p>
                <div class="form-group">
                    <label>Preview Logo &amp; Brand di Header</label>
                    <div class="logo-preview-bar">
                        <div style="width:42px; height:42px; border-radius:8px; overflow:hidden; background:#fff; display:flex; align-items:center; justify-content:center; padding:2px; flex-shrink:0;">
                            <img id="logo-preview-img" src="{{ site_logo_url() }}" alt="Preview Logo" style="width:100%; height:100%; object-fit:contain;">
                        </div>
                        <div style="display:flex; flex-direction:column; justify-content:center;">
                            <span id="preview-brand-title" style="color:#fff; font-size:16px; font-weight:800; letter-spacing:0.8px; line-height:1.15; font-family:'Plus Jakarta Sans',sans-serif;">{{ site_brand_title() }}</span>
                            <span id="preview-brand-sub" style="color:rgba(255,255,255,0.85); font-size:11.5px; font-weight:500; font-family:'Inter',sans-serif;">{{ site_brand_sub() }}</span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Upload File Logo Baru <small style="color:#6b7280;">(PNG transparan / WebP / SVG, max 2MB)</small></label>
                    <input type="file" name="site_logo_file" id="site-logo-input" accept="image/png,image/jpeg,image/svg+xml,image/webp" onchange="previewLogoFile(this)">
                    <small style="display:block; color:#64748b; margin-top:4px;">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                </div>
                @if(setting('site_logo'))
                    <div class="form-group" style="margin-top:8px;">
                        <label style="display:inline-flex; align-items:center; gap:8px; font-weight:500; cursor:pointer; color:#dc2626;">
                            <input type="checkbox" name="reset_site_logo" value="1" onchange="toggleResetLogo(this)">
                            <span>Kembalikan ke logo default bawaan sistem (Logo.png)</span>
                        </label>
                    </div>
                @endif
                <div class="form-group">
                    <label>Teks Judul Brand (Atas)</label>
                    <input type="text" name="site_brand_title" id="input-brand-title" value="{{ old('site_brand_title', setting('site_brand_title', 'KOPERASI')) }}" placeholder="KOPERASI" oninput="updateBrandPreview()">
                </div>
                <div class="form-group">
                    <label>Teks Sub-judul Brand (Bawah)</label>
                    <input type="text" name="site_brand_sub" id="input-brand-sub" value="{{ old('site_brand_sub', setting('site_brand_sub', 'Keluarga Alumni Menwa UGM')) }}" placeholder="Keluarga Alumni Menwa UGM" oninput="updateBrandPreview()">
                </div>
                <div class="modal-section-divider">Hero (Banner Utama Beranda)</div>
                <div class="form-group">
                    <label>Label Kecil (Eyebrow)</label>
                    <input type="text" name="hero_eyebrow" value="{{ old('hero_eyebrow', setting('hero_eyebrow')) }}" placeholder="KOPERASI KELUARGA ALUMNI MENWA UGM">
                </div>
                <div class="form-group">
                    <label>Judul Besar <small style="color:#6b7280;">(boleh pakai &lt;br&gt; untuk baris baru)</small></label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', setting('hero_title')) }}" placeholder="Wadah Kebersamaan &amp; Kemandirian">
                </div>
                <div class="form-group">
                    <label>Paragraf Deskripsi</label>
                    <textarea name="hero_paragraph" rows="3" placeholder="Deskripsi singkat hero banner...">{{ old('hero_paragraph', setting('hero_paragraph')) }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel-modal" onclick="closeModal('modal-informasi-halaman')">Batal</button>
                <button type="submit" class="btn-save-content">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- â”€â”€ MODAL 2: Tentang Kami â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ --}}
<div class="modal-overlay" id="modal-tentang-kami" onclick="closeModalOnBackdrop(event, 'modal-tentang-kami')">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h3>Tentang Kami</h3>
                <p>Profil, deskripsi, dan paragraf koperasi</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeModal('modal-tentang-kami')" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <form action="{{ route('admin.content.update') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="_section" value="tentang-kami">
            <div class="modal-body">
                <div class="form-group">
                    <label>Judul Section</label>
                    <input type="text" name="about_title" value="{{ old('about_title', setting('about_title', 'Tentang Kami')) }}" placeholder="Tentang Kami">
                </div>
                <div class="form-group">
                    <label>Paragraf 1</label>
                    <textarea name="about_paragraph_1" rows="4" placeholder="Tuliskan isi Paragraf 1...">{{ old('about_paragraph_1', setting('about_paragraph_1', 'Koperasi KAMENWAGAMA didirikan sebagai wadah kebersamaan dan kemandirian ekonomi bagi para alumni Resimen Mahasiswa Universitas Gadjah Mada.')) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Paragraf 2</label>
                    <textarea name="about_paragraph_2" rows="4" placeholder="Tuliskan isi Paragraf 2...">{{ old('about_paragraph_2', setting('about_paragraph_2', 'Kami berkomitmen untuk menyediakan barang-barang berkualitas tinggi yang mendukung kegiatan anggota dan melestarikan semangat kors korps alumni.')) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Paragraf 3</label>
                    <textarea name="about_paragraph_3" rows="4" placeholder="Tuliskan isi Paragraf 3...">{{ old('about_paragraph_3', setting('about_paragraph_3', 'Melalui koperasi ini, anggota dapat saling mendukung dan membangun jaringan profesional yang kuat di berbagai bidang kehidupan bermasyarakat.')) }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel-modal" onclick="closeModal('modal-tentang-kami')">Batal</button>
                <button type="submit" class="btn-save-content">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- â”€â”€ MODAL 3: Kontak â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ --}}
<div class="modal-overlay" id="modal-kontak" onclick="closeModalOnBackdrop(event, 'modal-kontak')">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h3>Kontak</h3>
                <p>Informasi kontak, WhatsApp, dan pengiriman koperasi</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeModal('modal-kontak')" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <form action="{{ route('admin.content.update') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="_section" value="kontak">
            <div class="modal-body">
                <div class="form-group">
                    <label>Judul Section Kontak (di Beranda)</label>
                    <input type="text" name="contact_title" value="{{ old('contact_title', setting('contact_title', 'Temukan Barang & Layanan yang Kamu Butuhkan')) }}" placeholder="Temukan Barang & Layanan yang Kamu Butuhkan">
                </div>
                <div class="form-group">
                    <label>Deskripsi Singkat Kontak</label>
                    <textarea name="contact_description" rows="2" placeholder="Bergabung bersama anggota Koperasi KAMENWAGAMA...">{{ old('contact_description', setting('contact_description', 'Bergabung bersama anggota Koperasi KAMENWAGAMA dan nikmati kemudahan berbelanja perlengkapan serta layanan terpercaya')) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Nomor WhatsApp Admin <small style="color:#6b7280;">(tanpa + dan spasi, contoh: 6281333149801)</small></label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', setting('whatsapp_number')) }}" placeholder="6281333149801">
                </div>
                <div class="form-group">
                    <label>Alamat / Lokasi Pengambilan Pesanan (COD / Bayar Tunai)</label>
                    <input type="text" name="cod_location" value="{{ old('cod_location', setting('cod_location')) }}" placeholder="Markas Komando Batalyon 1/Menwa UGM, Bulaksumur, Yogyakarta">
                </div>
                <div class="form-group">
                    <label>Nama Layanan Pengiriman</label>
                    <input type="text" name="shipping_name" value="{{ old('shipping_name', setting('shipping_name')) }}" placeholder="Reguler (Standar Koperasi)">
                </div>
                <div class="form-group">
                    <label>Biaya Pengiriman</label>
                    <input type="text" name="shipping_cost" value="{{ old('shipping_cost', setting('shipping_cost')) }}" placeholder="Rp0 (Gratis)">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel-modal" onclick="closeModal('modal-kontak')">Batal</button>
                <button type="submit" class="btn-save-content">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- â”€â”€ MODAL 4: Informasi Lainnya â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ --}}
<div class="modal-overlay" id="modal-informasi-lainnya" onclick="closeModalOnBackdrop(event, 'modal-informasi-lainnya')">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h3>Informasi Lainnya</h3>
                <p>Brand footer, deskripsi, dan teks copyright</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeModal('modal-informasi-lainnya')" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <form action="{{ route('admin.content.update') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="_section" value="informasi-lainnya">
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Brand / Teks Logo Footer</label>
                    <input type="text" name="footer_brand_name" value="{{ old('footer_brand_name', setting('footer_brand_name', 'KOPERASI KAMENWAGAMA')) }}" placeholder="KOPERASI KAMENWAGAMA">
                </div>
                <div class="form-group">
                    <label>Deskripsi Singkat Footer</label>
                    <textarea name="footer_description" rows="3" placeholder="Koperasi Keluarga Alumni Resimen Mahasiswa UGM...">{{ old('footer_description', setting('footer_description', 'Koperasi Keluarga Alumni Resimen Mahasiswa UGM. Menyediakan atribut resmi, perlengkapan lapangan, merchandise, serta berbagai layanan terpercaya.')) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Teks Copyright Footer</label>
                    <input type="text" name="footer_copyright" value="{{ old('footer_copyright', setting('footer_copyright', 'Hak Cipta Koperasi KAMENWAGAMA. All rights reserved.')) }}" placeholder="Hak Cipta Koperasi KAMENWAGAMA. All rights reserved.">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel-modal" onclick="closeModal('modal-informasi-lainnya')">Batal</button>
                <button type="submit" class="btn-save-content">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    var overlay = document.getElementById(id);
    if (overlay) {
        overlay.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }
}
function closeModal(id) {
    var overlay = document.getElementById(id);
    if (overlay) {
        overlay.classList.remove('is-open');
        document.body.style.overflow = '';
    }
}
function closeModalOnBackdrop(event, id) {
    if (event.target === event.currentTarget) { closeModal(id); }
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.is-open').forEach(function(overlay) {
            overlay.classList.remove('is-open');
        });
        document.body.style.overflow = '';
    }
});
@if ($errors->any())
    var section = '{{ old('_section') }}';
    if (section) { openModal('modal-' + section); }
@endif

function previewLogoFile(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('logo-preview-img');
            if (preview) { preview.src = e.target.result; }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function toggleResetLogo(checkbox) {
    var preview = document.getElementById('logo-preview-img');
    if (checkbox.checked && preview) { preview.src = "{{ asset('images/Logo.png') }}"; }
}
function updateBrandPreview() {
    var titleInput   = document.getElementById('input-brand-title');
    var subInput     = document.getElementById('input-brand-sub');
    var previewTitle = document.getElementById('preview-brand-title');
    var previewSub   = document.getElementById('preview-brand-sub');
    if (titleInput && previewTitle) { previewTitle.textContent = titleInput.value.trim() || 'KOPERASI'; }
    if (subInput   && previewSub)   { previewSub.textContent   = subInput.value.trim()   || 'Keluarga Alumni Menwa UGM'; }
}
</script>
@endsection

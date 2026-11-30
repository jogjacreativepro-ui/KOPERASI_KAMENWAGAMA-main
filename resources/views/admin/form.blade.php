@extends('layouts.admin')

@php
    $currentType = old('type', $product->type ?? $presetType ?? 'barang');
    $isJasa = ($currentType === 'jasa');
@endphp

@section('title', ($product ? 'Edit' : 'Tambah') . ' ' . ($isJasa ? 'Jasa' : 'Barang') . ' - Koperasi KAM UGM')

@section('content')

    <div class="container admin-wrap">
        <div class="admin-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <div>
                <a href="{{ route('admin.index', ['type' => $isJasa ? 'jasa' : 'barang']) }}" style="font-size:13px; color:#075B3A; text-decoration:none; display:inline-flex; align-items:center; gap:4px; margin-bottom:6px; font-weight:600;">
                    &larr; Kembali ke Kelola {{ $isJasa ? 'Jasa' : 'Barang' }}
                </a>
                <h2 style="margin:0;">{{ $product ? 'Edit ' . ($isJasa ? 'Jasa' : 'Barang') : 'Tambah ' . ($isJasa ? 'Jasa' : 'Barang') . ' Baru' }}</h2>
            </div>
            @if($product)
                <a href="{{ route('produk.show', $product->slug ?? $product->id) }}" target="_blank" class="action-link" style="background:#e0f2fe; color:#0369a1; padding:8px 14px; border-radius:8px; text-decoration:none; font-weight:600; display:inline-flex; align-items:center; gap:6px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"/></svg>
                    Lihat di Etalase
                </a>
            @endif
        </div>

        @if (session('status'))
            <div class="status-flash" style="margin-bottom:20px; background:#dcfce7; color:#15803d; border:1px solid #86efac; padding:12px 18px; border-radius:8px; font-weight:500;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="admin-login-error" style="margin-bottom:20px;">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════════════════ --}}
        {{-- SECTION KELOLA MEDIA (FOTO & VIDEO) JIKA MODE EDIT                --}}
        {{-- ═══════════════════════════════════════════════════════════════════ --}}
        @if ($product)
            <div class="form-card" style="margin-bottom: 24px; border: 1.5px solid #d1fae5; background: #ffffff;">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:14px; border-bottom:1px solid #f1f5f9; padding-bottom:16px; margin-bottom:18px;">
                    <div>
                        <h3 style="margin:0 0 4px 0; color:#0f172a; font-size:18px; display:flex; align-items:center; gap:8px;">
                            <span>📸🎥</span> Kelola Media (Foto &amp; Video)
                        </h3>
                        <p style="margin:0; font-size:13px; color:#64748b;">
                            Atur foto dan video untuk barang/jasa ini. Perubahan langsung tersinkron ke halaman detail dan homepage.
                        </p>
                    </div>

                    {{-- Limit Counters --}}
                    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                        @php
                            $imgCount = $product->media->where('type', 'image')->count();
                            $vidCount = $product->media->where('type', 'video')->count();
                            $totCount = $imgCount + $vidCount;
                        @endphp
                        <span class="media-pill" id="pill-img" style="background:#f1f5f9; padding:5px 12px; border-radius:20px; font-size:12px; font-weight:600; color:#334155;">
                            Foto: <strong id="cnt-img" style="color:{{ $imgCount >= 8 ? '#dc2626' : '#15803d' }}">{{ $imgCount }}</strong> / 8
                        </span>
                        <span class="media-pill" id="pill-vid" style="background:#f1f5f9; padding:5px 12px; border-radius:20px; font-size:12px; font-weight:600; color:#334155;">
                            Video: <strong id="cnt-vid" style="color:{{ $vidCount >= 2 ? '#dc2626' : '#2563eb' }}">{{ $vidCount }}</strong> / 2
                        </span>
                        <span class="media-pill" id="pill-tot" style="background:#f1f5f9; padding:5px 12px; border-radius:20px; font-size:12px; font-weight:600; color:#334155;">
                            Total: <strong id="cnt-tot" style="color:{{ $totCount >= 10 ? '#dc2626' : '#0f172a' }}">{{ $totCount }}</strong> / 10
                        </span>
                    </div>
                </div>

                {{-- Action / Upload Buttons --}}
                <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap; margin-bottom:18px;">
                    <button type="button" id="btn-trigger-photo" class="btn-primary" style="background:#075B3A; color:#ffffff; font-size:13px; padding:10px 18px; display:inline-flex; align-items:center; gap:6px; cursor:pointer; border:none; border-radius:6px; font-weight:600; box-shadow:0 1px 3px rgba(0,0,0,0.1);" onclick="document.getElementById('media-photo-input').click();">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        + Upload Foto (JPG, PNG, WEBP)
                    </button>
                    <input type="file" id="media-photo-input" accept=".jpg,.jpeg,.png,.webp" multiple style="display:none;" onchange="handleMediaUpload(this, 'image')">

                    <button type="button" id="btn-trigger-video" class="btn-primary" style="background:#0284c7; color:#ffffff; font-size:13px; padding:10px 18px; display:inline-flex; align-items:center; gap:6px; cursor:pointer; border:none; border-radius:6px; font-weight:600; box-shadow:0 1px 3px rgba(0,0,0,0.1);" onclick="document.getElementById('media-video-input').click();">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                        + Upload Video (MP4, WEBM)
                    </button>
                    <input type="file" id="media-video-input" accept=".mp4,.webm" multiple style="display:none;" onchange="handleMediaUpload(this, 'video')">

                    <span style="font-size:12px; color:#64748b;">
                        Tips: Foto maks 5MB, Video maks 50MB. Atur urutan dengan tombol panah.
                    </span>
                </div>

                {{-- Status notification bar for AJAX --}}
                <div id="media-alert" style="display:none; padding:10px 14px; border-radius:8px; font-size:13px; margin-bottom:16px;"></div>

                {{-- Media Cards Grid --}}
                <div id="media-grid" class="media-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(180px, 1fr)); gap:14px;">
                    @forelse ($product->media as $idx => $m)
                        <div class="media-card" id="media-card-{{ $m->id }}" data-id="{{ $m->id }}" data-type="{{ $m->type }}" data-order="{{ $m->sort_order }}" style="background:#f8fafc; border:1.5px solid {{ $m->is_primary ? '#16a34a' : '#e2e8f0' }}; border-radius:10px; overflow:hidden; display:flex; flex-direction:column; position:relative; transition:all .2s;">
                            
                            {{-- Top badges --}}
                            <div style="position:absolute; top:8px; left:8px; z-index:2; display:flex; gap:4px; flex-wrap:wrap;">
                                <span class="badge-type" style="background:rgba(15,23,42,0.75); color:white; font-size:10px; padding:2px 7px; border-radius:10px; font-weight:600; text-transform:uppercase;">
                                    {{ $m->type === 'video' ? '🎥 Video' : '📷 Foto' }}
                                </span>
                                @if($m->is_primary)
                                    <span class="badge-primary-flag" style="background:#16a34a; color:white; font-size:10px; padding:2px 8px; border-radius:10px; font-weight:700;">
                                        ★ Foto Utama
                                    </span>
                                @endif
                            </div>

                            {{-- Media Preview --}}
                            <div class="media-preview-box" style="position:relative; width:100%; height:130px; background:#000; overflow:hidden; display:flex; align-items:center; justify-content:center;">
                                @if ($m->type === 'video')
                                    <video src="{{ $m->url() }}" controls preload="metadata" style="width:100%; height:100%; object-fit:contain;"></video>
                                @else
                                    <img src="{{ $m->url() }}" alt="Media {{ $m->id }}" style="width:100%; height:100%; object-fit:cover;">
                                @endif
                            </div>

                            {{-- Card Controls --}}
                            <div class="media-actions" style="padding:10px; display:flex; flex-direction:column; gap:8px; flex:1; justify-content:space-between; background:white;">
                                <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px; color:#64748b;">
                                    <span class="media-idx-label" style="font-weight:600;">Urutan #{{ $idx + 1 }}</span>
                                    <div style="display:flex; gap:4px;">
                                        <button type="button" class="btn-reorder" onclick="moveMedia({{ $m->id }}, -1)" title="Geser ke kiri / urutan sebelumnya" style="border:1px solid #cbd5e1; background:white; border-radius:4px; padding:2px 8px; cursor:pointer; font-size:12px;">◀</button>
                                        <button type="button" class="btn-reorder" onclick="moveMedia({{ $m->id }}, 1)" title="Geser ke kanan / urutan selanjutnya" style="border:1px solid #cbd5e1; background:white; border-radius:4px; padding:2px 8px; cursor:pointer; font-size:12px;">▶</button>
                                    </div>
                                </div>

                                <div style="display:flex; gap:6px; align-items:center;">
                                    @if ($m->type === 'image')
                                        @if (!$m->is_primary)
                                            <button type="button" class="btn-set-primary" onclick="setPrimaryMedia({{ $m->id }})" style="flex:1; background:#f0fdf4; border:1px solid #86efac; color:#15803d; border-radius:6px; font-size:11px; padding:6px 8px; font-weight:600; cursor:pointer; transition:all .15s;">
                                                ☆ Jadikan Utama
                                            </button>
                                        @else
                                            <button type="button" disabled style="flex:1; background:#dcfce7; border:1px solid #86efac; color:#15803d; border-radius:6px; font-size:11px; padding:6px 8px; font-weight:700; cursor:default;">
                                                ✓ Foto Utama
                                            </button>
                                        @endif
                                    @else
                                        <span style="flex:1; font-size:11px; color:#64748b; text-align:center; padding:6px 0;">Video Media</span>
                                    @endif

                                    <button type="button" class="btn-del-media" onclick="deleteMedia({{ $m->id }})" title="Hapus media ini" style="background:#fef2f2; border:1px solid #fecaca; color:#dc2626; border-radius:6px; padding:6px 10px; cursor:pointer; font-size:12px; transition:all .15s;">
                                        🗑
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div id="media-empty-msg" style="grid-column:1/-1; text-align:center; padding:30px 20px; background:#f8fafc; border:1.5px dashed #cbd5e1; border-radius:10px; color:#64748b;">
                            <p style="margin:0 0 6px 0; font-weight:600; font-size:14px;">Belum ada foto atau video yang diunggah.</p>
                            <p style="margin:0; font-size:13px;">Klik tombol <strong>+ Upload Foto</strong> atau <strong>+ Upload Video</strong> di atas untuk menambahkan media.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════════════════ --}}
        {{-- FORM DATA PRODUK / JASA                                            --}}
        {{-- ═══════════════════════════════════════════════════════════════════ --}}
        <div class="form-card">
            <h3 style="margin-top:0; margin-bottom:18px; font-size:18px; color:#0f172a; border-bottom:1px solid #f1f5f9; padding-bottom:12px;">
                Informasi {{ $isJasa ? 'Jasa' : 'Barang' }}
            </h3>

            <form action="{{ $product ? route('admin.update', $product) : route('admin.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @if ($product) @method('PUT') @endif

                <div class="form-group">
                    <label>Tipe</label>
                    <select name="type" required readonly tabindex="-1" aria-readonly="true" style="pointer-events:none; background-color:#f8fafc; cursor:not-allowed;">
                        @if ($isJasa)
                            <option value="jasa" selected>Jasa</option>
                        @else
                            <option value="barang" selected>Barang</option>
                        @endif
                    </select>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category_id" id="category_id" required>
                        @foreach ($categories->where('type', $isJasa ? 'jasa' : 'barang') as $cat)
                            <option value="{{ $cat->id }}" data-type="{{ $cat->type }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>
                                {{ $cat->name }} ({{ $cat->type }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>{{ $isJasa ? 'Nama Barang / Jasa' : 'Nama Barang' }}</label>
                    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required placeholder="{{ $isJasa ? 'Contoh: Jasa Jahit / Bordir Seragam' : 'Contoh: Seragam Menwa UGM' }}">
                </div>

                <div class="form-group">
                    <label>Label Harga</label>
                    <input type="text" id="price_label_input" name="price_label"
                        value="{{ old('price_label', $product->price_label ?? '') }}"
                        required placeholder="Rp150.000"
                        style="ime-mode:disabled;"
                        oninput="syncPriceFromLabel(this.value)">
                    <small style="color:#64748b; font-size:12px;">Contoh: Rp150.000 atau Mulai Rp450.000</small>
                </div>

                {{-- Field harga angka: tetap dikirim ke server untuk kalkulasi, tidak ditampilkan --}}
                <input type="hidden" id="price_input" name="price"
                    value="{{ old('price', $product->price ?? 0) }}">

                @if (!$isJasa)
                    <div class="form-group" id="group-stock">
                        <label>Stok Barang (0 = Stok Habis)</label>
                        <input type="number" name="stock" id="stock_input" min="0" step="1" value="{{ old('stock', $product->stock ?? 0) }}" required>
                    </div>
                @else
                    <div class="form-group" id="group-duration">
                        <label>Durasi Layanan / Pengerjaan (opsional, contoh: "3 hari", "1-2 hari kerja")</label>
                        <input type="text" name="duration_label" id="duration_label_input" value="{{ old('duration_label', $product->duration_label ?? '') }}" placeholder="Contoh: 3 hari / 1-2 hari kerja">
                    </div>
                @endif

                <div class="form-group">
                    <label>Deskripsi / Narasi Barang atau Jasa (opsional)</label>
                    <textarea name="description" rows="5" placeholder="Tuliskan deskripsi lengkap atau alur jasa...">{{ old('description', $product->description ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Spesifikasi / Detail Teknis (opsional)</label>
                    <textarea name="specification" rows="4" placeholder="Tuliskan spesifikasi barang/jasa, bahan, dimensi, ketentuan, dsb...">{{ old('specification', $product->specification ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Badge (opsional: Terlaris / Baru)</label>
                    <input type="text" name="badge" value="{{ old('badge', $product->badge ?? '') }}" placeholder="Terlaris">
                </div>

                <div class="form-group checkbox-row" style="margin-bottom:8px;">
                    <input type="checkbox" id="is_trending" name="is_trending" value="1" @checked(old('is_trending', $product->is_trending ?? false))>
                    <label for="is_trending" style="margin:0; font-weight:600; color:#0f172a;">Tampilkan di section "Sedang Ramai Dicari"</label>
                </div>

                @if($product)
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px 14px; margin-bottom:18px; font-size:13px; color:#475569;">
                        <div style="display:flex; gap:18px; flex-wrap:wrap; align-items:center;">
                            <div>
                                <span style="color:#64748b;">Status Tampil:</span>
                                <strong style="color:{{ $product->is_trending ? '#075B3A' : '#64748b' }};">{{ $product->is_trending ? '🔥 ON (Aktif)' : 'OFF (Nonaktif)' }}</strong>
                            </div>
                            <div>
                                <span style="color:#64748b;">Total Pembelian:</span>
                                <strong style="color:#0f172a;">{{ number_format($product->sold_count > 0 ? $product->sold_count : $product->orders_count, 0, ',', '.') }}x</strong>
                            </div>
                            <div>
                                <span style="color:#64748b;">Pembelian Terakhir:</span>
                                @if($product->latest_purchase_label)
                                    <strong style="color:#d97706;" class="live-purchase-time" data-purchased-at="{{ $product->latest_purchased_at?->toISOString() }}">
                                        {{ $product->latest_purchase_label }}
                                    </strong>
                                @else
                                    <span style="color:#94a3b8; font-style:italic;">Belum ada transaksi berhasil</span>
                                @endif
                            </div>
                        </div>
                        <div style="font-size:11px; color:#94a3b8; margin-top:6px;">
                            * Informasi waktu dihitung otomatis dari transaksi riil yang valid/berhasil di database.
                        </div>
                    </div>
                @endif

                {{-- JIKA MODE TAMBAH BARU: TAMPILKAN MULTI-FILE UPLOAD LANGSUNG --}}
                @if (!$product)
                    <div style="background:#f0fdf4; border:1.5px solid #86efac; border-radius:12px; padding:18px; margin-bottom:20px;">
                        <h4 style="margin:0 0 8px 0; color:#166534; font-size:15px; display:flex; align-items:center; gap:8px;">
                            <span>📸🎥</span> Unggah Media Langsung (Maksimal 8 Foto &amp; 2 Video)
                        </h4>
                        <p style="margin:0 0 14px 0; font-size:13px; color:#15803d;">
                            Pilih beberapa foto sekaligus. Foto pertama otomatis menjadi foto utama. Anda dapat mengatur urutan dan media tambahan setelah menyimpan.
                        </p>

                        <div class="form-group" style="margin-bottom:14px;">
                            <label style="font-weight:600; color:#14532d;">Foto (Maks 8 File: JPG, JPEG, PNG, WEBP)</label>
                            <input type="file" name="photos[]" id="create-photos-input" accept=".jpg,.jpeg,.png,.webp" multiple onchange="previewCreateFiles(this, 'photos')">
                            <div id="preview-photos-box" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:8px;"></div>
                        </div>

                        <div class="form-group" style="margin-bottom:0;">
                            <label style="font-weight:600; color:#14532d;">Video (Maks 2 File: MP4, WEBM)</label>
                            <input type="file" name="videos[]" id="create-videos-input" accept=".mp4,.webm" multiple onchange="previewCreateFiles(this, 'videos')">
                            <div id="preview-videos-box" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:8px;"></div>
                        </div>
                    </div>
                @endif

                <button type="submit" class="btn-primary" style="font-size:15px; padding:12px 24px;">
                    {{ $product ? 'Simpan Perubahan Informasi' : ($isJasa ? 'Tambahkan Jasa' : 'Tambahkan Barang') }}
                </button>
            </form>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════════ --}}
        {{-- SECTION ULASAN & PENILAIAN PEMBELI UNTUK PRODUK INI                 --}}
        {{-- ═══════════════════════════════════════════════════════════════════ --}}
        @if ($product)
            <div class="form-card" style="margin-top: 24px; border: 1.5px solid #fef3c7; background: #ffffff;">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; border-bottom:1px solid #f1f5f9; padding-bottom:14px; margin-bottom:16px;">
                    <div>
                        <h3 style="margin:0 0 4px 0; color:#0f172a; font-size:18px; display:flex; align-items:center; gap:8px;">
                            <span>⭐</span> Ulasan Pembeli untuk {{ $isJasa ? 'Jasa' : 'Barang' }} Ini
                            <span style="font-size:13px; font-weight:600; background:#fef3c7; color:#b45309; padding:2px 8px; border-radius:12px;">
                                {{ $product->reviews->count() }} Ulasan (Rating: {{ $product->rating > 0 ? number_format($product->rating, 1) : '-' }} / 5.0)
                            </span>
                        </h3>
                        <p style="margin:0; font-size:13px; color:#64748b;">
                            Daftar ulasan yang diberikan oleh pelanggan untuk barang ini.
                        </p>
                    </div>
                    <a href="{{ route('admin.reviews.index', ['product_id' => $product->id]) }}" style="font-size:13px; font-weight:600; color:#075B3A; text-decoration:none;">
                        Buka di Kelola Ulasan &rarr;
                    </a>
                </div>

                @if($product->reviews && $product->reviews->count() > 0)
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        @foreach($product->reviews as $rev)
                            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
                                <div style="display:flex; gap:12px; align-items:flex-start;">
                                    <div style="width:34px; height:34px; border-radius:50%; background:linear-gradient(135deg, #075B3A, #008F4C); color:white; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; flex-shrink:0;">
                                        {{ strtoupper(substr($rev->customer_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="display:flex; align-items:center; gap:8px;">
                                            <strong style="font-size:14px; color:#0f172a;">{{ $rev->customer_name }}</strong>
                                            <div style="display:inline-flex; gap:1px; color:#f59e0b;">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="{{ $i <= $rev->rating ? '#f59e0b' : '#e2e8f0' }}"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                                @endfor
                                            </div>
                                            <span style="font-size:11px; color:#94a3b8;">{{ $rev->created_at->format('d M Y, H:i') }}</span>
                                        </div>
                                        @if($rev->comment)
                                            <div style="font-size:13px; color:#334155; margin-top:6px; background:white; border-left:3px solid #075B3A; padding:6px 10px; border-radius:0 4px 4px 0;">
                                                &ldquo;{{ $rev->comment }}&rdquo;
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <form action="{{ route('admin.reviews.destroy', $rev->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:#fee2e2; color:#dc2626; border:none; border-radius:6px; padding:5px 9px; font-size:11px; font-weight:600; cursor:pointer;" title="Hapus Ulasan">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center; padding:24px; color:#64748b; font-size:14px;">
                        Belum ada ulasan untuk barang/jasa ini.
                    </div>
                @endif
            </div>
        @endif
    </div>

    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    {{-- JAVASCRIPT KELOLA MEDIA                                             --}}
    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    <script>
    @if ($product)
        const PRODUCT_ID = {{ $product->id }};
        const CSRF_TOKEN = '{{ csrf_token() }}';
        const UPLOAD_URL = '{{ route("admin.media.upload", $product->id) }}';
        const REORDER_URL = '{{ route("admin.media.reorder", $product->id) }}';

        function showAlert(msg, isSuccess = true) {
            const el = document.getElementById('media-alert');
            if (!el) return;
            el.style.display = 'block';
            el.style.background = isSuccess ? '#dcfce7' : '#fee2e2';
            el.style.color = isSuccess ? '#15803d' : '#991b1b';
            el.style.border = '1px solid ' + (isSuccess ? '#86efac' : '#fca5a5');
            el.innerHTML = (isSuccess ? '✓ ' : '⚠ ') + msg;
            setTimeout(() => { el.style.display = 'none'; }, 4000);
        }

        function updateCounters(counts) {
            if (!counts) return;
            document.getElementById('cnt-img').textContent = counts.images;
            document.getElementById('cnt-img').style.color = counts.images >= 8 ? '#dc2626' : '#15803d';

            document.getElementById('cnt-vid').textContent = counts.videos;
            document.getElementById('cnt-vid').style.color = counts.videos >= 2 ? '#dc2626' : '#2563eb';

            document.getElementById('cnt-tot').textContent = counts.total;
            document.getElementById('cnt-tot').style.color = counts.total >= 10 ? '#dc2626' : '#0f172a';
        }

        // Handle AJAX upload
        function handleMediaUpload(input, type) {
            const files = input.files;
            if (!files || files.length === 0) return;

            const currImg = parseInt(document.getElementById('cnt-img').textContent) || 0;
            const currVid = parseInt(document.getElementById('cnt-vid').textContent) || 0;
            const currTot = parseInt(document.getElementById('cnt-tot').textContent) || 0;

            // Client-side validations
            if (currTot + files.length > 10) {
                showAlert('Total media tidak boleh melebihi 10 file. Sisa slot: ' + (10 - currTot), false);
                input.value = '';
                return;
            }

            if (type === 'image' && (currImg + files.length > 8)) {
                showAlert('Maksimal 8 foto per barang. Sisa slot foto: ' + (8 - currImg), false);
                input.value = '';
                return;
            }

            if (type === 'video' && (currVid + files.length > 2)) {
                showAlert('Maksimal 2 video per barang. Sisa slot video: ' + (2 - currVid), false);
                input.value = '';
                return;
            }

            const fd = new FormData();
            fd.append('_token', CSRF_TOKEN);
            fd.append('media_type', type);
            for (let i = 0; i < files.length; i++) {
                fd.append('files[]', files[i]);
            }

            const btn = type === 'image' ? document.getElementById('btn-trigger-photo') : document.getElementById('btn-trigger-video');
            const origText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = 'Mengunggah...';

            fetch(UPLOAD_URL, {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: fd
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = origText;
                input.value = '';

                if (data.success) {
                    showAlert(data.message, true);
                    updateCounters(data.counts);
                    // Reload media list
                    location.reload();
                } else {
                    showAlert(data.message || 'Gagal mengunggah media.', false);
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = origText;
                input.value = '';
                showAlert('Terjadi kesalahan saat mengunggah file.', false);
            });
        }

        // Handle delete
        function deleteMedia(mediaId) {
            if (!confirm('Hapus media ini dari barang?')) return;

            const url = '{{ url("admin/" . $product->id . "/media") }}/' + mediaId;
            const fd = new FormData();
            fd.append('_token', CSRF_TOKEN);
            fd.append('_method', 'DELETE');

            fetch(url, {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: fd
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, true);
                    const card = document.getElementById('media-card-' + mediaId);
                    if (card) card.remove();
                    updateCounters(data.counts);
                    location.reload();
                } else {
                    showAlert(data.message || 'Gagal menghapus media.', false);
                }
            })
            .catch(err => {
                showAlert('Terjadi kesalahan saat menghapus media.', false);
            });
        }

        // Handle set primary
        function setPrimaryMedia(mediaId) {
            const url = '{{ url("admin/" . $product->id . "/media") }}/' + mediaId + '/primary';
            const fd = new FormData();
            fd.append('_token', CSRF_TOKEN);

            fetch(url, {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: fd
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, true);
                    location.reload();
                } else {
                    showAlert(data.message || 'Gagal menetapkan foto utama.', false);
                }
            })
            .catch(err => {
                showAlert('Terjadi kesalahan saat memperbarui foto utama.', false);
            });
        }

        // Handle reordering
        function moveMedia(mediaId, direction) {
            const grid = document.getElementById('media-grid');
            const cards = Array.from(grid.querySelectorAll('.media-card'));
            const index = cards.findIndex(c => parseInt(c.dataset.id) === mediaId);
            if (index === -1) return;

            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= cards.length) return;

            // Swap in DOM
            if (direction > 0) {
                cards[targetIndex].after(cards[index]);
            } else {
                cards[targetIndex].before(cards[index]);
            }

            // Collect new order
            const newCards = Array.from(grid.querySelectorAll('.media-card'));
            const order = newCards.map(c => parseInt(c.dataset.id));

            // Update label
            newCards.forEach((c, i) => {
                const lbl = c.querySelector('.media-idx-label');
                if (lbl) lbl.textContent = 'Urutan #' + (i + 1);
            });

            // Send to server
            fetch(REORDER_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ order: order })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAlert('Urutan berhasil disimpan!', true);
                } else {
                    showAlert(data.message || 'Gagal menyimpan urutan.', false);
                }
            })
            .catch(err => {
                showAlert('Terjadi kesalahan saat menyimpan urutan.', false);
            });
        }
    @endif

    // Preview files when creating new product
    function previewCreateFiles(input, type) {
        const boxId = type === 'photos' ? 'preview-photos-box' : 'preview-videos-box';
        const box = document.getElementById(boxId);
        if (!box) return;
        box.innerHTML = '';

        const max = type === 'photos' ? 8 : 2;
        if (input.files.length > max) {
            alert('Maksimal ' + max + ' ' + (type === 'photos' ? 'foto' : 'video') + ' yang diperbolehkan.');
            input.value = '';
            return;
        }

        for (let i = 0; i < input.files.length; i++) {
            const file = input.files[i];
            const div = document.createElement('div');
            div.style.cssText = 'width:64px; height:64px; border-radius:6px; overflow:hidden; border:1px solid #cbd5e1; position:relative; background:#000;';

            if (type === 'photos') {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style.cssText = 'width:100%; height:100%; object-fit:cover;';
                div.appendChild(img);
                if (i === 0) {
                    const badge = document.createElement('span');
                    badge.textContent = 'Utama';
                    badge.style.cssText = 'position:absolute; bottom:2px; left:2px; right:2px; background:#16a34a; color:white; font-size:9px; text-align:center; border-radius:3px; font-weight:700;';
                    div.appendChild(badge);
                }
            } else {
                const vid = document.createElement('video');
                vid.src = URL.createObjectURL(file);
                vid.style.cssText = 'width:100%; height:100%; object-fit:cover;';
                div.appendChild(vid);
            }
            box.appendChild(div);
        }
    }

    // ── Price-label auto-format helpers ──────────────────────────────────────
    /**
     * Dipanggil setiap kali user mengetik di field Label Harga.
     * - Ekstrak angka → simpan ke hidden #price_input
     * - Jika isinya angka polos, auto-format ke "RpX.XXX.XXX" setelah jeda
     */
    function syncPriceFromLabel(val) {
        const numeric = val.replace(/\D/g, '');
        const priceInput = document.getElementById('price_input');
        if (priceInput) {
            priceInput.value = numeric || 0;
        }
        // Auto-format jika yang diketik hanya angka polos
        clearTimeout(window._priceLabelTimer);
        window._priceLabelTimer = setTimeout(function() {
            const labelInput = document.getElementById('price_label_input');
            if (!labelInput) return;
            const trimmed = labelInput.value.trim();
            if (/^\d+$/.test(trimmed) && parseInt(trimmed) > 0) {
                labelInput.value = 'Rp' + parseInt(trimmed).toLocaleString('id-ID');
            }
        }, 800);
    }

    /**
     * Format saat halaman dimuat.
     * Menangani: angka polos ("150000") dan "Rp" tanpa titik ("Rp270000").
     */
    function autoFormatPriceLabel() {
        const labelInput = document.getElementById('price_label_input');
        const priceInput = document.getElementById('price_input');
        if (!labelInput || !priceInput) return;

        const currentLabel = labelInput.value.trim();
        if (currentLabel === '') return;

        // Kasus 1: hanya angka polos
        if (/^\d+$/.test(currentLabel)) {
            labelInput.value = 'Rp' + parseInt(currentLabel).toLocaleString('id-ID');
            return;
        }
        // Kasus 2: "Rp" + angka polos tanpa titik (mis. "Rp270000")
        const rpRawMatch = currentLabel.match(/^Rp(\d+)$/);
        if (rpRawMatch) {
            labelInput.value = 'Rp' + parseInt(rpRawMatch[1]).toLocaleString('id-ID');
        }
    }

    // ── Dynamic Category Filter by Type ─────────────────────────────────────
    const ALL_CATEGORIES = @json($categories);

    function syncCategoriesByType(type) {
        const catSelect = document.getElementById('category_id');
        if (!catSelect || !Array.isArray(ALL_CATEGORIES)) return;

        const currentVal = catSelect.value;
        const targetType = (type || 'barang').toLowerCase();
        const filtered = ALL_CATEGORIES.filter(c => c.type === targetType);

        catSelect.innerHTML = '';
        let matched = false;
        filtered.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.id;
            opt.dataset.type = c.type;
            opt.textContent = c.name + ' (' + c.type + ')';
            if (String(c.id) === String(currentVal)) {
                opt.selected = true;
                matched = true;
            }
            catSelect.appendChild(opt);
        });

        if (!matched && filtered.length > 0) {
            catSelect.selectedIndex = 0;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        autoFormatPriceLabel();

        const typeSelect = document.querySelector('select[name="type"]');
        if (typeSelect) {
            typeSelect.addEventListener('change', function () {
                syncCategoriesByType(this.value);
            });
        }
    });
    </script>
@endsection
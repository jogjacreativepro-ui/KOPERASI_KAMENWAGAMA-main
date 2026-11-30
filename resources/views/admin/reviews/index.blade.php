@extends('layouts.admin')

@section('title', 'Kelola Ulasan & Penilaian - Koperasi KAM UGM')

@section('content')
<div class="container admin-wrap">

    {{-- Header --}}
    <div class="admin-header" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px; margin-bottom:24px;">
        <div>
            <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin:0 0 6px 0;">⭐ Kelola Ulasan &amp; Penilaian</h1>
            <p style="margin:0; font-size:14px; color:#64748b;">
                Pantau feedback, kepuasan pembeli, dan ulasan barang yang masuk dari customer.
            </p>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('status'))
        <div class="status-flash" style="background:#dcfce7; color:#15803d; border:1px solid #86efac; padding:12px 18px; border-radius:10px; margin-bottom:20px; font-size:14px; font-weight:600; display:flex; align-items:center; gap:8px;">
            <span>✓</span> {{ session('status') }}
        </div>
    @endif

    {{-- Stats Cards --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:16px; margin-bottom:24px;">
        
        <div style="background:white; border:1px solid #e2e8f0; border-radius:14px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.05); display:flex; align-items:center; gap:16px;">
            <div style="width:48px; height:48px; border-radius:12px; background:#f0fdf4; color:#16a34a; display:flex; align-items:center; justify-content:center; font-size:22px;">
                💬
            </div>
            <div>
                <div style="font-size:24px; font-weight:800; color:#0f172a; line-height:1.2;">{{ number_format($totalReviews, 0, ',', '.') }}</div>
                <div style="font-size:13px; color:#64748b; font-weight:500;">Total Ulasan</div>
            </div>
        </div>

        <div style="background:white; border:1px solid #e2e8f0; border-radius:14px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.05); display:flex; align-items:center; gap:16px;">
            <div style="width:48px; height:48px; border-radius:12px; background:#fffbeb; color:#f59e0b; display:flex; align-items:center; justify-content:center; font-size:22px;">
                ⭐
            </div>
            <div>
                <div style="font-size:24px; font-weight:800; color:#0f172a; line-height:1.2;">{{ $avgRating > 0 ? number_format($avgRating, 1) : '-' }} <span style="font-size:14px; color:#94a3b8; font-weight:500;">/ 5.0</span></div>
                <div style="font-size:13px; color:#64748b; font-weight:500;">Rata-rata Rating</div>
            </div>
        </div>

        <div style="background:white; border:1px solid #e2e8f0; border-radius:14px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.05); display:flex; align-items:center; gap:16px;">
            <div style="width:48px; height:48px; border-radius:12px; background:#ecfdf5; color:#059669; display:flex; align-items:center; justify-content:center; font-size:22px;">
                🌟
            </div>
            <div>
                <div style="font-size:24px; font-weight:800; color:#0f172a; line-height:1.2;">{{ number_format($fiveStarCount, 0, ',', '.') }}</div>
                <div style="font-size:13px; color:#64748b; font-weight:500;">Ulasan Bintang 5</div>
            </div>
        </div>

        <div style="background:white; border:1px solid #e2e8f0; border-radius:14px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.05); display:flex; align-items:center; gap:16px;">
            <div style="width:48px; height:48px; border-radius:12px; background:#fef2f2; color:#ef4444; display:flex; align-items:center; justify-content:center; font-size:22px;">
                ⚠️
            </div>
            <div>
                <div style="font-size:24px; font-weight:800; color:#0f172a; line-height:1.2;">{{ number_format($lowStarCount, 0, ',', '.') }}</div>
                <div style="font-size:13px; color:#64748b; font-weight:500;">Rating Rendah (&le; 2)</div>
            </div>
        </div>

    </div>

    {{-- Filters Card --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:14px; padding:18px 20px; margin-bottom:24px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <form action="{{ route('admin.reviews.index') }}" method="GET" style="display:flex; flex-wrap:wrap; gap:12px; align-items:center;">
            
            {{-- Search Input --}}
            <div style="flex:1; min-width:220px;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama pembeli atau isi ulasan..." 
                       style="width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:9px 14px; font-size:14px; outline:none; box-sizing:border-box;">
            </div>

            {{-- Filter by Product --}}
            <div style="min-width:180px;">
                <select name="product_id" style="width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:9px 12px; font-size:14px; outline:none; background:white; color:#334155;">
                    <option value="">Semua Barang</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                            {{ Str::limit($p->name, 35) }} ({{ ucfirst($p->type) }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter by Rating --}}
            <div style="min-width:140px;">
                <select name="rating" style="width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:9px 12px; font-size:14px; outline:none; background:white; color:#334155;">
                    <option value="">Semua Rating</option>
                    <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 Bintang)</option>
                    <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ (4 Bintang)</option>
                    <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>⭐⭐⭐ (3 Bintang)</option>
                    <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>⭐⭐ (2 Bintang)</option>
                    <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>⭐ (1 Bintang)</option>
                </select>
            </div>

            {{-- Submit and Reset --}}
            <button type="submit" style="background:#075B3A; color:white; border:none; padding:9px 18px; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer;">
                Filter
            </button>
            @if(request()->anyFilled(['q', 'product_id', 'rating']))
                <a href="{{ route('admin.reviews.index') }}" style="background:#f1f5f9; color:#475569; padding:9px 14px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600;">
                    Reset
                </a>
            @endif

        </form>
    </div>

    {{-- Reviews Table Card --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.05);">
        @if($reviews->count() > 0)
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; text-align:left; font-size:14px;">
                    <thead>
                        <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; color:#475569; font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">
                            <th style="padding:14px 18px; font-weight:600; width:50px;">No</th>
                            <th style="padding:14px 18px; font-weight:600; min-width:180px;">Pembeli</th>
                            <th style="padding:14px 18px; font-weight:600; min-width:200px;">Barang</th>
                            <th style="padding:14px 18px; font-weight:600; min-width:130px;">Rating</th>
                            <th style="padding:14px 18px; font-weight:600; min-width:260px;">Ulasan &amp; Komentar</th>
                            <th style="padding:14px 18px; font-weight:600; min-width:140px;">Waktu</th>
                            <th style="padding:14px 18px; font-weight:600; text-align:center; width:90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reviews as $index => $rev)
                            <tr style="border-bottom:1px solid #f1f5f9; transition:background .15s;" onmouseover="this.style.background='#fbfcfe'" onmouseout="this.style.background='white'">
                                
                                {{-- No --}}
                                <td style="padding:14px 18px; color:#94a3b8; font-weight:500;">
                                    {{ $reviews->firstItem() + $index }}
                                </td>

                                {{-- Pembeli --}}
                                <td style="padding:14px 18px;">
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <div style="width:34px; height:34px; border-radius:50%; background:linear-gradient(135deg, #075B3A, #008F4C); color:white; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; flex-shrink:0;">
                                            {{ strtoupper(substr($rev->customer_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:700; color:#0f172a; font-size:14px;">{{ $rev->customer_name }}</div>
                                            <span style="font-size:11px; background:#dcfce7; color:#15803d; padding:1px 6px; border-radius:4px; font-weight:600;">✓ Pembeli</span>
                                        </div>
                                    </div>
                                </td>

                                {{-- Produk --}}
                                <td style="padding:14px 18px;">
                                    @if($rev->product)
                                        <div style="display:flex; align-items:center; gap:10px;">
                                            <img src="{{ $rev->product->imageUrl() }}" alt="{{ $rev->product->name }}" 
                                                 style="width:40px; height:40px; border-radius:6px; object-fit:cover; border:1px solid #e2e8f0; flex-shrink:0;">
                                            <div>
                                                <a href="{{ route('admin.edit', $rev->product->id) }}" style="font-weight:600; color:#075B3A; text-decoration:none;" title="Edit barang/jasa">
                                                    {{ Str::limit($rev->product->name, 28) }}
                                                </a>
                                                <div style="display:flex; gap:6px; align-items:center; margin-top:2px;">
                                                    <span style="font-size:11px; color:#64748b; background:#f1f5f9; padding:1px 6px; border-radius:4px; text-transform:capitalize;">
                                                        {{ $rev->product->type }}
                                                    </span>
                                                    <a href="{{ route('produk.show', $rev->product->slug ?? $rev->product->id) }}" target="_blank" style="font-size:11px; color:#0284c7; text-decoration:none;">
                                                        Lihat &rarr;
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span style="color:#94a3b8; font-style:italic;">Barang telah dihapus</span>
                                    @endif
                                </td>

                                {{-- Rating --}}
                                <td style="padding:14px 18px;">
                                    <div style="display:flex; align-items:center; gap:6px;">
                                        <div style="display:inline-flex; gap:1px; color:#f59e0b;">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="{{ $i <= $rev->rating ? '#f59e0b' : '#e2e8f0' }}"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                            @endfor
                                        </div>
                                        <span style="font-weight:700; font-size:13px; color:#1e293b;">{{ $rev->rating }}.0</span>
                                    </div>
                                </td>

                                {{-- Ulasan & Komentar --}}
                                <td style="padding:14px 18px;">
                                    @if($rev->comment)
                                        <div style="color:#334155; line-height:1.5; font-size:13px; background:#f8fafc; border-left:3px solid #075B3A; padding:8px 12px; border-radius:0 6px 6px 0;">
                                            &ldquo;{{ $rev->comment }}&rdquo;
                                        </div>
                                    @else
                                        <span style="color:#94a3b8; font-size:13px; font-style:italic;">Hanya memberikan rating bintang</span>
                                    @endif
                                </td>

                                {{-- Waktu --}}
                                <td style="padding:14px 18px; color:#64748b; font-size:12px; white-space:nowrap;">
                                    <div>{{ $rev->created_at->format('d M Y') }}</div>
                                    <div style="color:#94a3b8;">{{ $rev->created_at->format('H:i') }} WIB</div>
                                </td>

                                {{-- Aksi --}}
                                <td style="padding:14px 18px; text-align:center;">
                                    <form action="{{ route('admin.reviews.destroy', $rev->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan dari {{ addslashes($rev->customer_name) }}? Rating barang akan dihitung ulang secara otomatis.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:#fee2e2; color:#dc2626; border:none; border-radius:6px; padding:6px 10px; font-size:12px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:4px; transition:all .15s;" title="Hapus Ulasan">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($reviews->hasPages())
                <div style="padding:16px 20px; border-top:1px solid #f1f5f9; display:flex; justify-content:center;">
                    {{ $reviews->links() }}
                </div>
            @endif

        @else
            {{-- Empty State --}}
            <div style="padding:60px 20px; text-align:center; color:#64748b;">
                <div style="font-size:48px; margin-bottom:12px;">💬</div>
                <h3 style="font-size:18px; font-weight:700; color:#0f172a; margin:0 0 6px 0;">Belum Ada Ulasan Ditemukan</h3>
                <p style="margin:0 0 16px 0; font-size:14px;">
                    @if(request()->anyFilled(['q', 'product_id', 'rating']))
                        Tidak ada ulasan yang cocok dengan kriteria filter Anda. Coba reset filter.
                    @else
                        Belum ada pelanggan yang mengirimkan ulasan untuk barang atau jasa.
                    @endif
                </p>
                @if(request()->anyFilled(['q', 'product_id', 'rating']))
                    <a href="{{ route('admin.reviews.index') }}" style="background:#075B3A; color:white; padding:8px 18px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600; display:inline-block;">
                        Reset Filter
                    </a>
                @endif
            </div>
        @endif
    </div>

</div>
@endsection

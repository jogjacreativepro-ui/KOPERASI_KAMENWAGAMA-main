@extends('layouts.admin')

@section('title', 'Dashboard Admin - Koperasi KAM UGM')

@section('content')

    <div class="container admin-dashboard">

        {{-- =========================
        WELCOME
        ========================== --}}

        <div class="dashboard-intro">

            <div>
                <h1>Dashboard Admin</h1>

                <p>
                    Kelola etalase barang dan jasa Koperasi KAM UGM
                    dari satu tempat.
                </p>
            </div>

        </div>


        {{-- =========================
        STATISTICS
        ========================== --}}

        <div class="dashboard-stats">

            <a href="{{ route('admin.index', ['type' => 'barang']) }}" class="dashboard-stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">

                <div class="stat-icon">📦</div>

                <div>
                    <div class="stat-number">{{ $totalBarang ?? \App\Models\Product::where('type', 'barang')->count() }}</div>
                    <div class="stat-label">Total Barang</div>
                </div>

            </a>


            <a href="{{ route('admin.index', ['type' => 'jasa']) }}" class="dashboard-stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">

                <div class="stat-icon">🛠</div>

                <div>
                    <div class="stat-number">{{ $totalJasa ?? \App\Models\Product::where('type', 'jasa')->count() }}</div>
                    <div class="stat-label">Total Jasa</div>
                </div>

            </a>


            <a href="{{ route('admin.orders.index') }}" class="dashboard-stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">

                <div class="stat-icon">🛒</div>

                <div>
                    <div class="stat-number">{{ $ordersToday ?? \App\Models\Order::whereDate('created_at', today())->count() }}</div>
                    <div class="stat-label">Pesanan Hari Ini</div>
                </div>

            </a>


            <a href="{{ route('admin.orders.index') }}" class="dashboard-stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">

                <div class="stat-icon">📑</div>

                <div>
                    <div class="stat-number">{{ $totalOrders ?? \App\Models\Order::count() }}</div>
                    <div class="stat-label">Total Pesanan</div>
                </div>

            </a>


            <a href="{{ route('admin.reviews.index') }}" class="dashboard-stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">

                <div class="stat-icon">⭐</div>

                <div>
                    <div class="stat-number">{{ $totalReviews ?? \App\Models\ProductReview::count() }}</div>
                    <div class="stat-label">Ulasan Pembeli</div>
                </div>

            </a>

        </div>


        {{-- =========================
        MANAGEMENT
        ========================== --}}

        <section class="dashboard-section">

            <div class="dashboard-section-header">

                <div>
                    <h2>Kelola Etalase</h2>

                    <p>
                        Pilih jenis etalase yang ingin dikelola.
                    </p>
                </div>

            </div>


            <div class="manage-grid">

                {{-- BARANG --}}

                <a href="{{ route('admin.index', ['type' => 'barang']) }}" class="manage-card">

                    <div class="manage-card-icon">
                        📦
                    </div>

                    <div class="manage-card-content">

                        <h3>Kelola Barang</h3>

                        <p>
                            Tambah, edit, hapus, dan atur
                            barang yang tersedia di etalase.
                        </p>

                        <span class="manage-card-count">
                            {{ $totalBarang ?? \App\Models\Product::where('type', 'barang')->count() }} barang aktif
                        </span>

                    </div>

                    <div class="manage-card-arrow">
                        →
                    </div>

                </a>


                {{-- JASA --}}

                <a href="{{ route('admin.index', ['type' => 'jasa']) }}" class="manage-card">

                    <div class="manage-card-icon">
                        🛠
                    </div>

                    <div class="manage-card-content">

                        <h3>Kelola Jasa</h3>

                        <p>
                            Tambah, edit, hapus, dan atur
                            jasa yang ditawarkan koperasi.
                        </p>

                        <span class="manage-card-count">
                            {{ $totalJasa ?? \App\Models\Product::where('type', 'jasa')->count() }} jasa aktif
                        </span>

                    </div>

                    <div class="manage-card-arrow">
                        →
                    </div>

                </a>

                {{-- PESANAN --}}

                <a href="{{ route('admin.orders.index') }}" class="manage-card">

                    <div class="manage-card-icon">
                        📑
                    </div>

                    <div class="manage-card-content">

                        <h3>Kelola Pesanan</h3>

                        <p>
                            Lihat daftar pesanan masuk, pantau status, dan update pesanan pelanggan.
                        </p>

                        <span class="manage-card-count">
                            {{ $totalOrders ?? \App\Models\Order::count() }} pesanan
                        </span>

                    </div>

                    <div class="manage-card-arrow">
                        →
                    </div>

                </a>

            </div>

        </section>


        {{-- =========================
        PRODUCT ACTIVITY
        ========================== --}}

        <section class="dashboard-section">

            <div class="dashboard-section-header">

                <div>
                    <h2>Aktivitas Barang</h2>

                    <p>
                        Ringkasan barang yang paling banyak dilihat
                        dan dibeli.
                    </p>
                </div>

            </div>


            <div class="activity-grid">

                {{-- MOST VIEWED --}}

                <div class="activity-card">

                    <div class="activity-title">

                        <div>
                            <h3>Paling Sering Dilihat</h3>
                        </div>

                        <span class="activity-icon">👁</span>

                    </div>


                    <div class="activity-list">

                        @forelse($picksSeringDilihat as $index => $item)
                        <div class="activity-item">

                            <div class="activity-rank">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>

                            <div class="activity-product">
                                <strong>{{ $item->name }}</strong>
                                <span>{{ ucfirst($item->type) }}</span>
                            </div>

                            <div class="activity-value">
                                {{ $item->views_count }}x
                            </div>

                        </div>
                        @empty
                        <div style="padding: 20px; text-align: center; color: var(--ink-muted);">
                            Belum ada data.
                        </div>
                        @endforelse

                    </div>

                </div>


                {{-- MOST PURCHASED --}}

                <div class="activity-card">

                    <div class="activity-title">

                        <div>
                            <h3>Paling Sering Dibeli</h3>
                        </div>

                        <span class="activity-icon">🛒</span>

                    </div>


                    <div class="activity-list">

                        @forelse($picksSeringDibeli as $index => $item)
                        <div class="activity-item">

                            <div class="activity-rank">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>

                            <div class="activity-product">
                                <strong>{{ $item->name }}</strong>
                                <span>{{ ucfirst($item->type) }}</span>
                            </div>

                            <div class="activity-value">
                                {{ $item->orders_count }}x
                            </div>

                        </div>
                        @empty
                        <div style="padding: 20px; text-align: center; color: var(--ink-muted);">
                            Belum ada data.
                        </div>
                        @endforelse

                    </div>

                </div>

            </div>

        </section>


        {{-- =========================
        RECENT REVIEWS
        ========================== --}}

        <section class="dashboard-section" style="margin-top: 32px;">

            <div class="dashboard-section-header" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:12px;">

                <div>
                    <h2>Ulasan &amp; Penilaian Terbaru</h2>

                    <p>
                        Feedback dan rating kepuasan yang baru saja diberikan oleh pembeli.
                    </p>
                </div>

                <a href="{{ route('admin.reviews.index') }}" style="color:#075B3A; font-weight:700; font-size:13px; text-decoration:none; display:inline-flex; align-items:center; gap:4px; margin-bottom:4px;">
                    Lihat Semua Ulasan &rarr;
                </a>

            </div>

            @if(isset($recentReviews) && $recentReviews->count() > 0)
                <div style="background:white; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                    @foreach($recentReviews as $rev)
                        <div style="padding:16px 20px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
                            <div style="display:flex; gap:12px; align-items:flex-start;">
                                <div style="width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg, #075B3A, #008F4C); color:white; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; flex-shrink:0;">
                                    {{ strtoupper(substr($rev->customer_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="display:flex; align-items:center; gap:8px;">
                                        <strong style="color:#0f172a; font-size:14px;">{{ $rev->customer_name }}</strong>
                                        <div style="display:inline-flex; gap:1px; color:#f59e0b;">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="{{ $i <= $rev->rating ? '#f59e0b' : '#e2e8f0' }}"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                            @endfor
                                        </div>
                                    </div>
                                    <div style="font-size:13px; color:#475569; margin:4px 0;">
                                        @if($rev->comment)
                                            &ldquo;{{ $rev->comment }}&rdquo;
                                        @else
                                            <span style="color:#94a3b8; font-style:italic;">Hanya memberikan rating bintang</span>
                                        @endif
                                    </div>
                                    <div style="font-size:12px; color:#64748b;">
                                        Barang: <strong style="color:#075B3A;">{{ $rev->product->name ?? 'Barang' }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div style="font-size:12px; color:#94a3b8; white-space:nowrap;">
                                {{ $rev->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="background:white; border:1px solid #e2e8f0; border-radius:14px; padding:28px; text-align:center; color:#64748b; font-size:14px;">
                    Belum ada ulasan yang masuk dari pembeli.
                </div>
            @endif

        </section>


        {{-- =========================
        QUICK INFO
        ========================== --}}

        <section class="dashboard-note">

            <div class="dashboard-note-icon">
                💡
            </div>

            <div>
                <strong>Catatan Dashboard</strong>

                <p>
                    Data aktivitas barang dan statistik pesanan saat ini sudah terhubung dan menampilkan data secara riil dari database.
                </p>
            </div>

        </section>

    </div>

@endsection
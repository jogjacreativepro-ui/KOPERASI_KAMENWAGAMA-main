<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin - Koperasi KAM UGM')</title>

    @include('partials.favicons')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=4">
</head>
<body class="admin-body">

    @php
        $currentRoute   = request()->route()?->getName();
        $currentPath    = request()->path();
        $typeParam      = request()->query('type');

        // Determine which sidebar item is active
        $isAdminDash    = $currentRoute === 'admin.dashboard';
        $isAdminOrders  = str_starts_with($currentRoute ?? '', 'admin.orders');
        $isAdminReviews = str_starts_with($currentRoute ?? '', 'admin.reviews');
        $isAdminCats    = str_starts_with($currentRoute ?? '', 'admin.categories');
        $isAdminContent = str_starts_with($currentRoute ?? '', 'admin.content');

        // Barang: list with type=barang, tambah with type=barang, edit where product->type=barang
        $editProductType = isset($product) ? ($product->type ?? null) : null;
        $formPresetType  = $presetType ?? null;
        $resolvedType    = $editProductType ?? $formPresetType ?? $typeParam ?? null;

        $isAdminBarang = false;
        $isAdminJasa   = false;
        if (in_array($currentRoute, ['admin.index', 'admin.create', 'admin.edit', 'admin.update', 'admin.store', 'admin.destroy',
                                      'admin.media.upload', 'admin.media.destroy', 'admin.media.primary', 'admin.media.reorder'])) {
            if ($resolvedType === 'jasa') {
                $isAdminJasa   = true;
            } else {
                $isAdminBarang = true; // default to barang if no type known
            }
        }
    @endphp

    <aside class="admin-sidebar">
        <div class="admin-brand-header">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                <div class="brand-logo-wrap">
                    <img src="{{ asset('images/logo-koperasi.png') }}" alt="Logo Koperasi Indonesia" class="brand-logo-img">
                </div>
                <div class="brand-text">
                    <span class="brand-title">KAM UGM</span>
                    <span class="brand-subtitle">Admin Panel</span>
                </div>
            </a>
        </div>

        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ $isAdminDash ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.orders.index') }}" class="{{ $isAdminOrders ? 'active' : '' }}">Kelola Pesanan</a>
            <a href="{{ route('admin.reviews.index') }}" class="{{ $isAdminReviews ? 'active' : '' }}" style="display:flex; justify-content:space-between; align-items:center;">
                <span>Kelola Ulasan</span>
                @php $totalReviewBadge = \App\Models\ProductReview::count(); @endphp
                @if($totalReviewBadge > 0)
                    <span style="background:rgba(245,158,11,0.2); color:#b45309; padding:1px 7px; border-radius:10px; font-size:11px; font-weight:700;">{{ $totalReviewBadge }}</span>
                @endif
            </a>
            <a href="{{ route('admin.index', ['type' => 'barang']) }}" class="{{ $isAdminBarang ? 'active' : '' }}">Kelola Barang</a>
            <a href="{{ route('admin.index', ['type' => 'jasa']) }}" class="{{ $isAdminJasa ? 'active' : '' }}">Kelola Jasa</a>
            <a href="{{ route('admin.categories.index') }}" class="{{ $isAdminCats ? 'active' : '' }}">Kelola Kategori</a>
            <a href="{{ route('admin.content.edit') }}" class="{{ $isAdminContent ? 'active' : '' }}">Kelola Konten Halaman</a>
        </nav>

        <div class="admin-sidebar-footer">
            <a href="{{ route('home') }}" class="admin-nav-link-muted">&larr; Lihat Website</a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="admin-logout-btn">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        @php
            // Build breadcrumb trail
            $breadcrumbs = [['label' => 'Admin', 'url' => route('admin.dashboard')]];

            if ($isAdminDash) {
                $breadcrumbs[] = ['label' => 'Dashboard', 'url' => null];
            } elseif ($isAdminOrders) {
                $breadcrumbs[] = ['label' => 'Kelola Pesanan', 'url' => route('admin.orders.index')];
                if ($currentRoute === 'admin.orders.show') {
                    $breadcrumbs[] = ['label' => 'Detail Pesanan', 'url' => null];
                }
            } elseif ($isAdminReviews) {
                $breadcrumbs[] = ['label' => 'Kelola Ulasan', 'url' => route('admin.reviews.index')];
            } elseif ($isAdminCats) {
                $breadcrumbs[] = ['label' => 'Kelola Kategori', 'url' => route('admin.categories.index')];
                if (in_array($currentRoute, ['admin.categories.create', 'admin.categories.store'])) {
                    $breadcrumbs[] = ['label' => 'Tambah Kategori', 'url' => null];
                } elseif (in_array($currentRoute, ['admin.categories.edit', 'admin.categories.update'])) {
                    $breadcrumbs[] = ['label' => 'Edit Kategori', 'url' => null];
                }
            } elseif ($isAdminContent) {
                $breadcrumbs[] = ['label' => 'Kelola Konten Halaman', 'url' => null];
            } elseif ($isAdminBarang) {
                $breadcrumbs[] = ['label' => 'Kelola Barang', 'url' => route('admin.index', ['type' => 'barang'])];
                if (in_array($currentRoute, ['admin.create', 'admin.store'])) {
                    $breadcrumbs[] = ['label' => 'Tambah Barang', 'url' => null];
                } elseif (in_array($currentRoute, ['admin.edit', 'admin.update'])) {
                    $breadcrumbs[] = ['label' => 'Edit Barang', 'url' => null];
                }
            } elseif ($isAdminJasa) {
                $breadcrumbs[] = ['label' => 'Kelola Jasa', 'url' => route('admin.index', ['type' => 'jasa'])];
                if (in_array($currentRoute, ['admin.create', 'admin.store'])) {
                    $breadcrumbs[] = ['label' => 'Tambah Jasa', 'url' => null];
                } elseif (in_array($currentRoute, ['admin.edit', 'admin.update'])) {
                    $breadcrumbs[] = ['label' => 'Edit Jasa', 'url' => null];
                }
            }
        @endphp
        <nav class="admin-breadcrumb" aria-label="Breadcrumb">
            @foreach ($breadcrumbs as $i => $crumb)
                @if ($crumb['url'] && !$loop->last)
                    <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                    <span class="admin-breadcrumb-sep">&rsaquo;</span>
                @else
                    <span class="admin-breadcrumb-current">{{ $crumb['label'] }}</span>
                @endif
            @endforeach
        </nav>

        @yield('content')

        <footer class="admin-footer" style="margin-top: 40px; padding: 20px 0; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0;">
            <span>{{ setting('footer_copyright') ?: 'Hak Cipta Koperasi KAMENWAGAMA. All rights reserved.' }}</span>
        </footer>
    </main>

</body>
</html>
@extends('layouts.admin')

@section('title', 'Kelola Kategori - Koperasi KAM UGM')

@section('content')

    <div class="container admin-wrap">
        @if (session('status'))
            <div class="status-flash">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="status-flash" style="background-color: #fef2f2; color: #b91c1c; border-color: #f87171;">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="admin-header">
            <h2 style="margin:0;">Kelola Kategori ({{ $categories->count() }})</h2>
            <a href="{{ route('admin.categories.create') }}" class="btn-primary">+ Tambah Kategori</a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Tipe</th>
                    <th>Jumlah Barang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $index => $category)
                    <tr>
                        <td data-label="No">{{ $index + 1 }}</td>
                        <td data-label="Nama Kategori">{{ $category->name }}</td>
                        <td data-label="Slug">{{ $category->slug }}</td>
                        <td data-label="Tipe">{{ ucfirst($category->type) }}</td>
                        <td data-label="Jumlah Barang">{{ $category->products_count }}</td>
                        <td data-label="Aksi">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="action-link edit">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display:inline;"
                                onsubmit="return confirm('Hapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-link delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:40px; color:var(--ink-soft);">Belum ada kategori. Klik
                            "+ Tambah Kategori" untuk membuat baru.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection

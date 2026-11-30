@extends('layouts.admin')

@section('title', ($category ? 'Edit' : 'Tambah') . ' Kategori - Koperasi KAM UGM')

@section('content')

    <div class="container admin-wrap">
        <div class="admin-header">
            <h2>{{ $category ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h2>
            <a href="{{ route('admin.categories.index') }}" style="text-decoration:none; color:var(--koperasi-green); font-weight:500;">&larr; Kembali</a>
        </div>

        @if ($errors->any())
            <div class="admin-login-error" style="margin-bottom:20px;">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <form action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST">
                @csrf
                @if ($category) @method('PUT') @endif

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label>Tipe</label>
                    <select name="type" required>
                        <option value="barang" @selected(old('type', $category->type ?? '') === 'barang')>Barang</option>
                        <option value="jasa" @selected(old('type', $category->type ?? '') === 'jasa')>Jasa</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">{{ $category ? 'Simpan Perubahan' : 'Tambahkan Kategori' }}</button>
            </form>
        </div>
    </div>
@endsection

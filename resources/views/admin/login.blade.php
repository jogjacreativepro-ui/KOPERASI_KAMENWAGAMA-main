@extends('layouts.admin-guest')

@section('title', 'Login Admin - Koperasi KAM UGM')

@section('content')
<div class="admin-login">

    <div class="admin-login-card">

        <div class="admin-login-header">
            <div class="admin-login-logo">
                <img src="{{ asset('images/logo-koperasi.png') }}" alt="Logo Koperasi Indonesia">
            </div>

            <h2>Login Admin</h2>
            <p>Khusus pengurus koperasi</p>
        </div>

        @if ($errors->any())
            <div class="admin-login-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="admin-login-group">
                <label>Password Admin</label>
                <input
                    type="password"
                    name="password"
                    required
                    autofocus
                    placeholder="Masukkan password admin"
                >
            </div>

            <button type="submit" class="admin-login-button">
                Masuk ke Admin
            </button>
        </form>

        <div class="admin-login-back">
            <a href="{{ route('home') }}">
                &larr; Kembali ke Beranda
            </a>
        </div>

    </div>

</div>
@endsection
{{-- Favicon & Web App Icons --}}
@php
    $favVer = file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : 1;
@endphp
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ $favVer }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v={{ $favVer }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ $favVer }}">
<link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}?v={{ $favVer }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v={{ $favVer }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}?v={{ $favVer }}">
<meta name="theme-color" content="#009846">
<meta name="msapplication-TileColor" content="#009846">

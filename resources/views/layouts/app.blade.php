<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Koperasi Keluarga Alumni Menwa UGM')</title>

    @include('partials.favicons')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : time() }}">
</head>
<body>
    @yield('content')

    <script>
    // Header shadow on scroll
    window.addEventListener('scroll', function() {
        var hdr = document.getElementById('site-header');
        if (hdr) hdr.classList.toggle('scrolled', window.scrollY > 10);
    });

    // Mobile nav toggle
    function toggleMobileNav() {
        var nav = document.getElementById('main-nav');
        var btn = document.getElementById('hdr-hamburger');
        if (nav) nav.classList.toggle('open');
        if (btn) btn.classList.toggle('open');
    }

    // Live update dynamic purchase relative time in natural Indonesian
    function updateLivePurchaseTimes() {
        document.querySelectorAll('.live-purchase-time[data-purchased-at]').forEach(function(el) {
            var iso = el.getAttribute('data-purchased-at');
            if (!iso) return;
            var date = new Date(iso);
            if (isNaN(date.getTime())) return;

            var now = new Date();
            var diffSec = Math.max(0, Math.floor((now.getTime() - date.getTime()) / 1000));
            var text = '';

            if (diffSec < 60) {
                text = 'Baru saja dibeli';
            } else {
                var diffMin = Math.floor(diffSec / 60);
                if (diffMin < 60) {
                    text = 'Baru dibeli ' + diffMin + ' menit yang lalu';
                } else {
                    var diffHour = Math.floor(diffMin / 60);
                    if (diffHour < 24) {
                        text = 'Baru dibeli ' + diffHour + ' jam yang lalu';
                    } else {
                        var diffDay = Math.floor(diffHour / 24);
                        if (diffDay < 7) {
                            text = 'Baru dibeli ' + diffDay + ' hari yang lalu';
                        } else if (diffDay < 30) {
                            var diffWeek = Math.floor(diffDay / 7);
                            text = 'Baru dibeli ' + diffWeek + ' minggu yang lalu';
                        } else {
                            var diffMonth = Math.floor(diffDay / 30);
                            if (diffMonth < 12) {
                                text = 'Baru dibeli ' + diffMonth + ' bulan yang lalu';
                            } else {
                                var diffYear = Math.floor(diffDay / 365);
                                text = 'Baru dibeli ' + diffYear + ' tahun yang lalu';
                            }
                        }
                    }
                }
            }
            el.innerHTML = '🔥 ' + text;
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateLivePurchaseTimes();
        setInterval(updateLivePurchaseTimes, 30000);
    });
    </script>
</body>
</html>

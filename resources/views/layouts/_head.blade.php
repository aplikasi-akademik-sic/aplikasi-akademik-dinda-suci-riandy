{{-- Isi <head> yang sama untuk semua halaman (dipakai layouts/app dan layouts/guest) --}}
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="{{ ($tema ?? 'system') === 'system' ? 'light dark' : $tema }}">
<title>@yield('title') · {{ __('Aplikasi Akademik') }}</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
{{-- ?v=... memaksa browser memuat CSS terbaru setiap kali file CSS diubah --}}
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
<script>
    // Tema "Ikuti sistem": pakai mode gelap jika perangkat sedang memakai mode gelap,
    // dan ikut berubah saat pengaturan perangkat diubah.
    (function () {
        var html = document.documentElement;
        if (html.dataset.tema !== 'system') return;
        var gelap = window.matchMedia('(prefers-color-scheme: dark)');
        function terapkan() { html.dataset.mode = gelap.matches ? 'dark' : 'light'; }
        terapkan();
        gelap.addEventListener('change', terapkan);
    })();

    // Menu dropdown (pilihan bahasa) ditutup saat mengklik di luar menu
    document.addEventListener('click', function (event) {
        document.querySelectorAll('details.dropdown[open]').forEach(function (menu) {
            if (!menu.contains(event.target)) menu.removeAttribute('open');
        });
    });
</script>

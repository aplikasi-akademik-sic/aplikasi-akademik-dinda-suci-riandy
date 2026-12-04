<!DOCTYPE html>
{{-- data-tema: pilihan pengguna (light/dark/system). data-mode: tampilan yang dipakai (light/dark). --}}
<html lang="{{ app()->getLocale() }}" data-tema="{{ $tema ?? 'system' }}" data-mode="{{ ($tema ?? 'system') === 'dark' ? 'dark' : 'light' }}">
<head>
    @include('layouts._head')
</head>
<body>
    {{-- Layout untuk halaman sebelum login (tanpa menu) --}}
    @yield('content')
</body>
</html>

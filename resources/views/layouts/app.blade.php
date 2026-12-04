<!DOCTYPE html>
{{-- data-tema: pilihan pengguna (light/dark/system). data-mode: tampilan yang dipakai (light/dark). --}}
<html lang="{{ app()->getLocale() }}" data-tema="{{ $tema ?? 'system' }}" data-mode="{{ ($tema ?? 'system') === 'dark' ? 'dark' : 'light' }}">
<head>
    @include('layouts._head')
</head>
<body>
    {{-- Layout untuk halaman setelah login: header hijau berisi menu di atas, isi halaman di bawahnya --}}
    <div class="app">
        <header class="appbar">
            <div class="appbar-inner">
                <a href="{{ route('dashboard') }}" class="brand">
                    <span class="brand-mark"><x-icon name="graduation" size="20" /></span>
                    <span class="brand-text">
                        <strong>{{ __('Aplikasi Akademik') }}</strong>
                        <small>{{ __('Kelas SI C') }}</small>
                    </span>
                </a>

                <nav class="nav" aria-label="{{ __('Menu utama') }}">
                    <a href="{{ route('dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('dashboard')])
                       @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                        <x-icon name="dashboard" /> {{ __('Dashboard') }}
                    </a>
                    <a href="{{ route('mahasiswa.index') }}" @class(['nav-link', 'active' => request()->routeIs('mahasiswa.*')])
                       @if (request()->routeIs('mahasiswa.*')) aria-current="page" @endif>
                        <x-icon name="users" /> {{ __('Mahasiswa') }}
                    </a>
                    <a href="{{ route('jadwal.index') }}" @class(['nav-link', 'active' => request()->routeIs('jadwal.*')])
                       @if (request()->routeIs('jadwal.*')) aria-current="page" @endif>
                        <x-icon name="calendar" /> {{ __('Jadwal') }}
                    </a>
                </nav>

                <div class="appbar-actions">
                    {{-- Ganti tema dan bahasa --}}
                    <x-preferensi />

                    <span class="appbar-divider" aria-hidden="true"></span>

                    <div class="appbar-user">
                        <x-avatar :name="auth()->user()->name" size="sm" />
                        <span class="user-meta">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ auth()->user()->email }}</small>
                        </span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm" title="{{ __('Logout') }}">
                                <x-icon name="logout" size="16" /> <span class="btn-label">{{ __('Logout') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            <x-flash />

            {{-- Isi halaman diambil dari @section('content') di setiap view --}}
            @yield('content')
        </main>

        <footer class="app-footer">
            <span>© {{ now()->year }} {{ __('Aplikasi Akademik') }} · {{ __('Kelas SI C') }}</span>
            <span>Collaborative Computing · {{ __('Proyek kelompok') }}</span>
        </footer>
    </div>
</body>
</html>

@extends('layouts.guest')

@section('title', __('Login'))

@section('content')
    <div class="auth">
        {{-- Panel kiri: identitas aplikasi (disembunyikan di layar kecil) --}}
        <section class="auth-aside">
            <div class="brand">
                <span class="brand-mark"><x-icon name="graduation" size="20" /></span>
                <span class="brand-text">
                    <strong>{{ __('Aplikasi Akademik') }}</strong>
                    <small>{{ __('Kelas SI C') }}</small>
                </span>
            </div>

            <div class="auth-pitch">
                <h2>{{ __('Data akademik kelas, rapi dalam satu tempat.') }}</h2>
                <p>{{ __('Kelola data mahasiswa dan jadwal perkuliahan dengan cepat, tanpa spreadsheet yang tercecer.') }}</p>

                <ul class="auth-features">
                    <li>
                        <span class="auth-feature-icon"><x-icon name="users" size="16" /></span>
                        <span><strong>{{ __('Data mahasiswa') }}</strong> {{ __('NIM, jurusan, dan semester setiap mahasiswa.') }}</span>
                    </li>
                    <li>
                        <span class="auth-feature-icon"><x-icon name="calendar" size="16" /></span>
                        <span><strong>{{ __('Jadwal perkuliahan') }}</strong> {{ __('Tersusun per hari, Senin sampai Sabtu.') }}</span>
                    </li>
                    <li>
                        <span class="auth-feature-icon"><x-icon name="shield" size="16" /></span>
                        <span><strong>{{ __('Akses terbatas') }}</strong> {{ __('Hanya bisa dibuka setelah login.') }}</span>
                    </li>
                </ul>
            </div>

            <p class="auth-foot">Collaborative Computing · {{ __('Kelas SI C') }}</p>
        </section>

        {{-- Panel kanan: form login --}}
        <section class="auth-main">
            {{-- Ganti tema dan bahasa, di pojok kanan atas --}}
            <div class="auth-top">
                <x-preferensi />
            </div>

            <div class="auth-card">
                <div class="brand brand-mobile">
                    <span class="brand-mark"><x-icon name="graduation" size="20" /></span>
                    <span class="brand-text">
                        <strong>{{ __('Aplikasi Akademik') }}</strong>
                        <small>{{ __('Kelas SI C') }}</small>
                    </span>
                </div>

                <h1>{{ __('Login') }}</h1>
                <p class="auth-subtitle">{{ __('Masuk ke Aplikasi Akademik dengan akun Anda.') }}</p>

                <x-flash />

                {{-- novalidate: pengecekan isian dilakukan oleh Laravel, bukan oleh browser --}}
                <form action="{{ route('login.proses') }}" method="POST" class="form-stack" novalidate>
                    @csrf

                    <div class="field">
                        <label for="email">{{ __('Email') }}</label>
                        <div class="input-icon">
                            <x-icon name="mail" size="16" />
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="nama@email.com" autocomplete="username" autofocus
                                   @error('email') aria-invalid="true" @enderror>
                        </div>
                        @error('email')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">{{ __('Password') }}</label>
                        <div class="input-icon">
                            <x-icon name="lock" size="16" />
                            <input type="password" id="password" name="password"
                                   placeholder="{{ __('Masukkan password') }}" autocomplete="current-password"
                                   @error('password') aria-invalid="true" @enderror>
                        </div>
                        @error('password')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        {{ __('Login') }} <x-icon name="arrow-right" size="16" />
                    </button>
                </form>
            </div>

            <p class="auth-copy">© {{ now()->year }} {{ __('Aplikasi Akademik') }} · {{ __('Kelas SI C') }}</p>
        </section>
    </div>
@endsection

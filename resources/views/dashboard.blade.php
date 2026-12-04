@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
    <div class="page-header">
        <div>
            <p class="eyebrow">{{ $tanggal }}</p>
            <h1>{{ __('Selamat datang, :nama', ['nama' => auth()->user()->name]) }}</h1>
            <p class="page-subtitle">{{ __('Ringkasan data mahasiswa dan jadwal perkuliahan.') }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('jadwal.create') }}" class="btn btn-secondary">
                <x-icon name="calendar" size="16" /> {{ __('Tambah Jadwal') }}
            </a>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
                <x-icon name="plus" size="16" /> {{ __('Tambah Mahasiswa') }}
            </a>
        </div>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="stats">
        <a href="{{ route('mahasiswa.index') }}" class="card stat">
            <span class="stat-top">
                <span class="stat-label">{{ __('Jumlah mahasiswa') }}</span>
                <span class="stat-icon"><x-icon name="users" size="16" /></span>
            </span>
            <span class="stat-value">{{ $jumlahMahasiswa }}</span>
            <span class="stat-meta">{{ trans_choice('dari :count jurusan', $perJurusan->count()) }}</span>
        </a>
        <a href="{{ route('jadwal.index') }}" class="card stat">
            <span class="stat-top">
                <span class="stat-label">{{ __('Jumlah jadwal kuliah') }}</span>
                <span class="stat-icon"><x-icon name="calendar" size="16" /></span>
            </span>
            <span class="stat-value">{{ $jumlahJadwal }}</span>
            <span class="stat-meta">{{ trans_choice('tersebar di :count hari', $jadwalPerHari->count()) }}</span>
        </a>
        <a href="{{ route('jadwal.index') }}" class="card stat">
            <span class="stat-top">
                <span class="stat-label">{{ __('Total SKS') }}</span>
                <span class="stat-icon"><x-icon name="book" size="16" /></span>
            </span>
            <span class="stat-value">{{ $totalSks }}</span>
            <span class="stat-meta">{{ __('dari seluruh jadwal') }}</span>
        </a>
        <a href="{{ route('jadwal.index') }}" class="card stat">
            <span class="stat-top">
                <span class="stat-label">{{ __('Dosen pengampu') }}</span>
                <span class="stat-icon"><x-icon name="presentation" size="16" /></span>
            </span>
            <span class="stat-value">{{ $jumlahDosen }}</span>
            <span class="stat-meta">{{ __('mengajar minggu ini') }}</span>
        </a>
    </div>

    {{-- Jadwal mingguan: satu kolom untuk setiap hari --}}
    <section class="card">
        <header class="card-header">
            <div>
                <h2>{{ __('Jadwal minggu ini') }}</h2>
                <p class="card-subtitle">{{ __('Senin sampai Sabtu, diurutkan berdasarkan jam mulai.') }}</p>
            </div>
            <a href="{{ route('jadwal.index') }}" class="link-more">{{ __('Lihat semua') }} <x-icon name="arrow-right" size="14" /></a>
        </header>

        <div class="week">
            @foreach ($daftarHari as $hari)
                <div @class(['day', 'is-today' => $hari === $hariIni])>
                    <div class="day-head">
                        {{-- Nama hari di database tetap Bahasa Indonesia, hanya tampilannya yang diterjemahkan --}}
                        <span>{{ __($hari) }}</span>
                        @if ($hari === $hariIni)
                            <span class="badge badge-accent">{{ __('Hari ini') }}</span>
                        @endif
                    </div>

                    @forelse ($jadwalPerHari->get($hari, collect()) as $item)
                        {{-- title: nama lengkap muncul saat kursor diarahkan, jika judul terpotong --}}
                        <a href="{{ route('jadwal.edit', $item) }}" class="slot" title="{{ $item->mata_kuliah }} ({{ $item->kode_mk }})">
                            <span class="slot-time"><x-icon name="clock" size="12" /> {{ substr($item->jam_mulai, 0, 5) }}–{{ substr($item->jam_selesai, 0, 5) }}</span>
                            <span class="slot-title">{{ $item->mata_kuliah }}</span>
                            <span class="slot-meta"><x-icon name="map-pin" size="12" /> <span>{{ $item->ruang }}</span></span>
                        </a>
                    @empty
                        <p class="day-empty">{{ __('Tidak ada kelas') }}</p>
                    @endforelse
                </div>
            @endforeach
        </div>
    </section>

    <div class="grid-2">
        {{-- Mahasiswa yang terakhir ditambahkan --}}
        <section class="card">
            <header class="card-header">
                <h2>{{ __('Mahasiswa terbaru') }}</h2>
                <a href="{{ route('mahasiswa.index') }}" class="link-more">{{ __('Lihat semua') }} <x-icon name="arrow-right" size="14" /></a>
            </header>

            @if ($mahasiswaTerbaru->isEmpty())
                <div class="empty empty-sm">
                    <p class="empty-title">{{ __('Belum ada data mahasiswa.') }}</p>
                </div>
            @else
                <ul class="list">
                    @foreach ($mahasiswaTerbaru as $mhs)
                        <li>
                            <x-avatar :name="$mhs->nama" />
                            <span class="list-main">
                                <strong>{{ $mhs->nama }}</strong>
                                <span>{{ $mhs->nim }} · {{ $mhs->jurusan }}</span>
                            </span>
                            <span class="badge">{{ __('Semester :angka', ['angka' => $mhs->semester]) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Sebaran mahasiswa per jurusan --}}
        <section class="card">
            <header class="card-header">
                <h2>{{ __('Mahasiswa per jurusan') }}</h2>
            </header>

            @if ($perJurusan->isEmpty())
                <div class="empty empty-sm">
                    <p class="empty-title">{{ __('Belum ada data mahasiswa.') }}</p>
                </div>
            @else
                <div class="bars">
                    @foreach ($perJurusan as $jurusan => $jumlah)
                        @php($persen = round($jumlah / $jumlahMahasiswa * 100))
                        <div>
                            <div class="bar-label">
                                <span>{{ $jurusan }}</span>
                                <span class="muted">{{ trans_choice(':count mahasiswa', $jumlah) }} · {{ $persen }}%</span>
                            </div>
                            <div class="bar"><span style="width: {{ $persen }}%"></span></div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection

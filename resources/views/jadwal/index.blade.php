@extends('layouts.app')

@section('title', __('Jadwal Perkuliahan'))

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ __('Jadwal Perkuliahan') }}</h1>
            <p class="page-subtitle">
                {{ trans_choice(':count kelas', $jadwal->count()) }} · {{ trans_choice(':count SKS', $jadwal->sum('sks')) }} {{ __('per minggu') }}
            </p>
        </div>
        <a href="{{ route('jadwal.create') }}" class="btn btn-primary">
            <x-icon name="plus" size="16" /> {{ __('Tambah Jadwal') }}
        </a>
    </div>

    <div class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Jam') }}</th>
                        <th>{{ __('Mata Kuliah') }}</th>
                        <th class="text-center">{{ __('SKS') }}</th>
                        <th>{{ __('Dosen') }}</th>
                        <th>{{ __('Ruang') }}</th>
                        <th class="text-end">{{ __('Aksi') }}</th>
                    </tr>
                </thead>

                {{-- $jadwal sudah urut Senin-Sabtu dari controller, lalu dikelompokkan per hari --}}
                @forelse ($jadwal->groupBy('hari') as $hari => $daftar)
                    <tbody>
                        <tr class="group-row">
                            <th colspan="6" scope="colgroup">
                                {{ __($hari) }}
                                <span class="group-meta">{{ trans_choice(':count kelas', $daftar->count()) }} · {{ trans_choice(':count SKS', $daftar->sum('sks')) }}</span>
                            </th>
                        </tr>

                        @foreach ($daftar as $item)
                            <tr>
                                {{-- substr(..., 0, 5) mengambil jam:menit saja, misalnya 08:00 --}}
                                <td class="mono nowrap">{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</td>
                                <td>
                                    <div class="cell-course">
                                        <span class="code">{{ $item->kode_mk }}</span>
                                        <strong>{{ $item->mata_kuliah }}</strong>
                                    </div>
                                </td>
                                <td class="text-center">{{ $item->sks }}</td>
                                <td>{{ $item->dosen }}</td>
                                <td class="nowrap">
                                    <span class="with-icon"><x-icon name="map-pin" size="14" /> {{ $item->ruang }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="row-actions">
                                        <a href="{{ route('jadwal.edit', $item) }}" class="btn btn-ghost btn-sm">
                                            <x-icon name="pencil" size="15" /> {{ __('Ubah') }}
                                        </a>

                                        <form action="{{ route('jadwal.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm(@js(__('Yakin ingin menghapus jadwal :matkul hari :hari?', ['matkul' => $item->mata_kuliah, 'hari' => __($item->hari)])))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost-danger btn-sm">
                                                <x-icon name="trash" size="15" /> {{ __('Hapus') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <span class="empty-icon"><x-icon name="calendar" size="22" /></span>
                                    <p class="empty-title">{{ __('Belum ada jadwal perkuliahan.') }}</p>
                                    <p class="muted">{{ __('Tambahkan jadwal pertama untuk menyusun kalender kuliah.') }}</p>
                                    <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm">
                                        <x-icon name="plus" size="15" /> {{ __('Tambah Jadwal') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                @endforelse
            </table>
        </div>
    </div>
@endsection

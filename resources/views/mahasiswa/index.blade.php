@extends('layouts.app')

@section('title', __('Data Mahasiswa'))

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ __('Data Mahasiswa') }}</h1>
            <p class="page-subtitle">{{ trans_choice(':count mahasiswa terdaftar', $mahasiswa->count()) }}</p>
        </div>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
            <x-icon name="plus" size="16" /> {{ __('Tambah Mahasiswa') }}
        </a>
    </div>

    <div class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Nama & Email') }}</th>
                        <th>{{ __('NIM') }}</th>
                        <th>{{ __('Jurusan') }}</th>
                        <th class="text-center">{{ __('Semester') }}</th>
                        <th class="text-end">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswa as $mhs)
                        <tr>
                            <td>
                                <div class="cell-person">
                                    <x-avatar :name="$mhs->nama" />
                                    <span class="cell-person-text">
                                        <strong>{{ $mhs->nama }}</strong>
                                        <small>{{ $mhs->email }}</small>
                                    </span>
                                </div>
                            </td>
                            <td class="mono">{{ $mhs->nim }}</td>
                            <td>{{ $mhs->jurusan }}</td>
                            <td class="text-center"><span class="badge">{{ $mhs->semester }}</span></td>
                            <td class="text-end">
                                <div class="row-actions">
                                    <a href="{{ route('mahasiswa.edit', $mhs) }}" class="btn btn-ghost btn-sm">
                                        <x-icon name="pencil" size="15" /> {{ __('Ubah') }}
                                    </a>

                                    {{-- Hapus memakai form method DELETE, dengan konfirmasi dulu --}}
                                    <form action="{{ route('mahasiswa.destroy', $mhs) }}" method="POST"
                                          onsubmit="return confirm(@js(__('Yakin ingin menghapus data :nama?', ['nama' => $mhs->nama])))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost-danger btn-sm">
                                            <x-icon name="trash" size="15" /> {{ __('Hapus') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <span class="empty-icon"><x-icon name="inbox" size="22" /></span>
                                    <p class="empty-title">{{ __('Belum ada data mahasiswa.') }}</p>
                                    <p class="muted">{{ __('Tambahkan mahasiswa pertama untuk mulai mengelola data.') }}</p>
                                    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm">
                                        <x-icon name="plus" size="15" /> {{ __('Tambah Mahasiswa') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

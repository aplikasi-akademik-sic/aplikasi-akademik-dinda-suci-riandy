@extends('layouts.app')

@section('title', 'Jadwal Perkuliahan')

@section('content')
    <div class="page-title">
        <h1>Jadwal Perkuliahan</h1>
        <a href="{{ route('jadwal.create') }}" class="btn">+ Tambah Jadwal</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Dosen</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Ruang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwal as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_mk }}</td>
                    <td>{{ $item->mata_kuliah }}</td>
                    <td>{{ $item->sks }}</td>
                    <td>{{ $item->dosen }}</td>
                    <td>{{ $item->hari }}</td>
                    {{-- substr(..., 0, 5) mengambil jam:menit saja, misalnya 08:00 --}}
                    <td>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</td>
                    <td>{{ $item->ruang }}</td>
                    <td>
                        <a href="{{ route('jadwal.edit', $item) }}" class="btn btn-small">Ubah</a>

                        <form action="{{ route('jadwal.destroy', $item) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-small btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada jadwal perkuliahan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

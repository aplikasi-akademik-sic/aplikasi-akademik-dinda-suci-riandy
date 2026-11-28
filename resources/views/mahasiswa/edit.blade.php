@extends('layouts.app')

@section('title', 'Ubah Mahasiswa')

@section('content')
    <h1>Ubah Mahasiswa</h1>

    <div class="card">
        <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            @include('mahasiswa._form')

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

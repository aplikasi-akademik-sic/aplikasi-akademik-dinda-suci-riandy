@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <h1>Tambah Mahasiswa</h1>

    <div class="card">
        <form action="{{ route('mahasiswa.store') }}" method="POST" novalidate>
            @csrf

            @include('mahasiswa._form')

            <div class="form-actions">
                <button type="submit" class="btn">Simpan</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

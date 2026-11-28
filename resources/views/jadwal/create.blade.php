@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
    <h1>Tambah Jadwal</h1>

    <div class="card">
        <form action="{{ route('jadwal.store') }}" method="POST" novalidate>
            @csrf

            @include('jadwal._form')

            <div class="form-actions">
                <button type="submit" class="btn">Simpan</button>
                <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

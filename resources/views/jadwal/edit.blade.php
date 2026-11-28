@extends('layouts.app')

@section('title', 'Ubah Jadwal')

@section('content')
    <h1>Ubah Jadwal</h1>

    <div class="card">
        <form action="{{ route('jadwal.update', $jadwal) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            @include('jadwal._form')

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('title', __('Tambah Mahasiswa'))

@section('content')
    <div class="page-header">
        <div>
            <a href="{{ route('mahasiswa.index') }}" class="back-link">
                <x-icon name="arrow-left" size="16" /> {{ __('Data Mahasiswa') }}
            </a>
            <h1>{{ __('Tambah Mahasiswa') }}</h1>
            <p class="page-subtitle">{{ __('Lengkapi data di bawah ini. Semua kolom wajib diisi.') }}</p>
        </div>
    </div>

    <form action="{{ route('mahasiswa.store') }}" method="POST" class="card form-card" novalidate>
        @csrf

        @include('mahasiswa._form')

        <div class="form-footer">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">{{ __('Batal') }}</a>
            <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
        </div>
    </form>
@endsection

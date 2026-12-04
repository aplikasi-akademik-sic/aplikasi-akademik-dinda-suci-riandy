@extends('layouts.app')

@section('title', __('Ubah Mahasiswa'))

@section('content')
    <div class="page-header">
        <div>
            <a href="{{ route('mahasiswa.index') }}" class="back-link">
                <x-icon name="arrow-left" size="16" /> {{ __('Data Mahasiswa') }}
            </a>
            <h1>{{ __('Ubah Mahasiswa') }}</h1>
            <p class="page-subtitle">{{ __('Mengubah data') }} <strong>{{ $mahasiswa->nama }}</strong> ({{ $mahasiswa->nim }}).</p>
        </div>
    </div>

    <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST" class="card form-card" novalidate>
        @csrf
        @method('PUT')

        @include('mahasiswa._form')

        <div class="form-footer">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">{{ __('Batal') }}</a>
            <button type="submit" class="btn btn-primary">{{ __('Simpan Perubahan') }}</button>
        </div>
    </form>
@endsection

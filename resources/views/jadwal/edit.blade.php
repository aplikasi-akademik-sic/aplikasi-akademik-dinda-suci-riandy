@extends('layouts.app')

@section('title', __('Ubah Jadwal'))

@section('content')
    <div class="page-header">
        <div>
            <a href="{{ route('jadwal.index') }}" class="back-link">
                <x-icon name="arrow-left" size="16" /> {{ __('Jadwal Perkuliahan') }}
            </a>
            <h1>{{ __('Ubah Jadwal') }}</h1>
            <p class="page-subtitle">{{ __('Mengubah jadwal') }} <strong>{{ $jadwal->mata_kuliah }}</strong> ({{ $jadwal->kode_mk }}).</p>
        </div>
    </div>

    <form action="{{ route('jadwal.update', $jadwal) }}" method="POST" class="card form-card" novalidate>
        @csrf
        @method('PUT')

        @include('jadwal._form')

        <div class="form-footer">
            <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">{{ __('Batal') }}</a>
            <button type="submit" class="btn btn-primary">{{ __('Simpan Perubahan') }}</button>
        </div>
    </form>
@endsection

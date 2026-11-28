@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>

    <div class="cards">
        {{-- Ringkasan data dari setiap fitur ditampilkan di sini --}}
    </div>
@endsection

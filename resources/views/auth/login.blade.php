@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="card login-card">
        <h1>Login</h1>
        <p class="muted">Masuk ke Aplikasi Akademik</p>

        {{-- novalidate: pengecekan isian dilakukan oleh Laravel, bukan oleh browser --}}
        <form action="{{ route('login.proses') }}" method="POST" novalidate>
            @csrf

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn btn-block">Login</button>
        </form>
    </div>
@endsection

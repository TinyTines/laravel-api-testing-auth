@extends('layouts.app')

@section('title', 'Login - Toko Bangunan Cahaya Maju')
@section('container_class', 'center-content')

@section('content')
<div class="glass-card auth-card">
    <h1>Login</h1>
    <p class="subtitle">Sign in untuk melanjutkan</p>

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    <form action="{{ route('login.submit') }}" method="post">
        @csrf        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Masukkan email anda" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Masukkan password anda" required>
        </div>

        <button type="submit" class="btn">Login</button>
    </form>

    <p class="footer-text">Belum punya akun? <a href="{{ route('halaman.registrasi') }}">Daftar di sini</a></p>
</div>
@endsection

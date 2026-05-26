@extends('layouts.app')

@section('title', 'Registrasi - Toko Bangunan Cahaya Maju')
@section('container_class', 'center-content')

@section('content')
<div class="glass-card auth-card">
    <h2>Registrasi</h2>
    <p class="subtitle">Isi formulir untuk membuat akun baru</p>

    <form action="{{ route('registrasi.submit') }}" method="post">
        @csrf
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" name="name" id="name" placeholder="Masukkan nama lengkap" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Masukkan email anda" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Buat password baru" required>
        </div>
        
        <button type="submit" class="btn">Buat Akun</button>
    </form>

    <p class="footer-text">Sudah ada akun? <a href="{{ route('hal.login') }}">Login di sini</a></p>
</div>
@endsection

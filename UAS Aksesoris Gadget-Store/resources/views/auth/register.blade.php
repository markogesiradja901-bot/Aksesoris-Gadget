@extends('layouts.app')
@section('title', 'Daftar - Toko Aksesoris Gadget')
@section('content')
<div class="form-card auth-card"><h1 class="section-title">Daftar Akun Pembeli</h1>
<form action="{{ route('register') }}" method="POST">@csrf
<label>Nama Lengkap</label><input type="text" name="name" value="{{ old('name') }}" required>
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Password (minimal 6 karakter)</label><input type="password" name="password" required>
<label>Konfirmasi Password</label><input type="password" name="password_confirmation" required>
<button class="btn btn-block" type="submit">Daftar Sekarang</button>
</form><p class="form-note">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>.</p></div>
@endsection

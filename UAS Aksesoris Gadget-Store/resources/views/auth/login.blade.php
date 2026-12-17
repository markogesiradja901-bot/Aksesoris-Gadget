@extends('layouts.app')
@section('title', 'Login - Toko Aksesoris Gadget')
@section('content')
<div class="form-card auth-card"><h1 class="section-title">Login</h1>
<form action="{{ route('login') }}" method="POST">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>
<label>Password</label><input type="password" name="password" required>
<button class="btn btn-block" type="submit">Login</button>
</form><p class="form-note">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>.</p></div>
@endsection

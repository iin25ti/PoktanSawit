@extends('layouts.auth')
@section('title', 'Login')

@section('content')
    <h2 class="h5 fw-bold mb-3">Masuk Pengurus Kelompok Tani</h2>
    <form method="POST" action="{{ route('login.proses') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Kata Sandi</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-success w-100">Masuk</button>
    </form>
    <hr>
    <p class="text-center mb-1">Belum punya akun? <a href="{{ route('register') }}">Daftarkan kelompok tani</a></p>
    <p class="text-center small mb-0"><a href="{{ route('admin.login') }}" class="text-muted">Login Super Admin</a></p>
@endsection

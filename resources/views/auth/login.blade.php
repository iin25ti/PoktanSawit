@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
    <h2 class="fw-bold mb-4">Masuk</h2>

    @error('login')
        <div class="alert alert-danger d-flex gap-2"><i class="bi bi-exclamation-circle-fill"></i><div>{{ $message }}</div></div>
    @enderror

    <form method="POST" action="{{ route('login.proses') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" autofocus
                   class="form-control form-control-lg @error('email') is-invalid @enderror">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Kata Sandi</label>
            <div class="input-group input-group-lg has-validation">
                <input type="password" id="password" name="password" autocomplete="current-password"
                       class="form-control @error('password') is-invalid @enderror">
                <button type="button" class="btn btn-outline-secondary" data-toggle-password="password" title="Lihat kata sandi"><i class="bi bi-eye"></i></button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-success btn-lg w-100">Masuk</button>
    </form>

    <p class="text-center mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold text-success">Daftar</a></p>
@endsection

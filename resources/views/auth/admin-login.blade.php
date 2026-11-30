@extends('layouts.auth')
@section('title', 'Login Admin')

@section('content')
    <h2 class="h5 fw-bold mb-3"><i class="bi bi-shield-lock text-success"></i> Login Super Admin</h2>
    <form method="POST" action="{{ route('admin.login.proses') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Kata Sandi</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-success w-100">Masuk sebagai Admin</button>
    </form>
    <p class="text-center small mt-3 mb-0"><a href="{{ route('login') }}" class="text-muted">&larr; Login pengurus kelompok tani</a></p>
@endsection

@extends('layouts.app')
@section('title', 'Kelola Akun')

@section('content')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-ps">
                <div class="card-header">Data Diri</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('akun.update') }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input name="nama_user" value="{{ old('nama_user', $user->nama_user) }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" class="form-control">
                        </div>
                        <button class="btn btn-success">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-ps">
                <div class="card-header">Ubah Kata Sandi</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('akun.password') }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Kata Sandi Lama</label>
                            <input type="password" name="password_lama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kata Sandi Baru</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ulangi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button class="btn btn-success">Ubah Kata Sandi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

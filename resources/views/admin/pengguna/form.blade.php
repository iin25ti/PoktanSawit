@extends('layouts.app')
@section('title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.pengguna.index') }}">Pengguna</a></li>@endsection

@section('content')
    <div class="card card-ps" style="max-width: 760px">
        <form method="POST" action="{{ $user->exists ? route('admin.pengguna.update', $user) : route('admin.pengguna.store') }}">
            @csrf
            @if ($user->exists) @method('PUT') @endif
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama</label>
                        <input name="nama_user" value="{{ old('nama_user', $user->nama_user) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Peran</label>
                        <select name="role" class="form-select" @disabled($user->is(auth()->user()))>
                            <option value="pengguna" @selected(old('role', $user->role) === 'pengguna')>Pengguna</option>
                            <option value="super_admin" @selected(old('role', $user->role) === 'super_admin')>Super Admin</option>
                        </select>
                        @if ($user->is(auth()->user()))<input type="hidden" name="role" value="{{ $user->role }}">@endif
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status Akun</label>
                        <select name="status_akun" class="form-select" @disabled($user->is(auth()->user()))>
                            @foreach (['aktif', 'menunggu', 'nonaktif'] as $s)
                                <option value="{{ $s }}" @selected(old('status_akun', $user->status_akun) === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        @if ($user->is(auth()->user()))<input type="hidden" name="status_akun" value="aktif">@endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kata Sandi {!! $user->exists ? '<small class="text-secondary">(kosongkan jika tidak diubah)</small>' : '' !!}</label>
                        <input type="password" name="password" class="form-control" @required(! $user->exists)>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ulangi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>
                <div class="form-text">Akun peran Pengguna sebaiknya dibuat lewat halaman registrasi agar terhubung dengan data kelompok tani.</div>
            </div>
            <div class="card-footer">
                <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('admin.pengguna.index') }}" class="btn btn-link">Batal</a>
            </div>
        </form>
    </div>
@endsection

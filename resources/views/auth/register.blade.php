@extends('layouts.auth')
@section('title', 'Registrasi')
@section('box', 'register-box-lebar')

@section('content')
    <h2 class="h5 fw-bold mb-1">Registrasi Akun & Kelompok Tani</h2>
    <p class="text-muted small">Akun akan aktif setelah data kelompok diverifikasi oleh Super Admin.</p>
    <form method="POST" action="{{ route('register.proses') }}">
        @csrf
        <div class="row g-4">
            <div class="col-md-6">
                <h3 class="h6 text-success fw-bold border-bottom pb-2">Data Akun Pengurus</h3>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input name="nama_user" value="{{ old('nama_user') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. Telepon / WA</label>
                    <input name="no_telepon" value="{{ old('no_telepon') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata Sandi <small class="text-muted">(min. 8 karakter)</small></label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ulangi Kata Sandi</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>
            <div class="col-md-6">
                <h3 class="h6 text-success fw-bold border-bottom pb-2">Data Awal Kelompok Tani</h3>
                <div class="mb-3">
                    <label class="form-label">Nama Kelompok Tani</label>
                    <input name="nama_kelompok" value="{{ old('nama_kelompok') }}" class="form-control" placeholder="Poktan ..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Desa / Kecamatan</label>
                    @include('partials.opsi-desa', ['terpilih' => old('id_desa')])
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Sekretariat</label>
                    <input name="alamat" value="{{ old('alamat') }}" class="form-control">
                </div>
                <div class="row">
                    <div class="col-7 mb-3">
                        <label class="form-label">Nama Ketua</label>
                        <input name="nama_ketua" value="{{ old('nama_ketua') }}" class="form-control" required>
                    </div>
                    <div class="col-5 mb-3">
                        <label class="form-label">Tahun Berdiri</label>
                        <input type="number" name="tahun_berdiri" value="{{ old('tahun_berdiri') }}" class="form-control" min="1950" max="{{ date('Y') }}">
                    </div>
                </div>
            </div>
        </div>
        <button class="btn btn-success w-100">Daftar</button>
    </form>
    <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection

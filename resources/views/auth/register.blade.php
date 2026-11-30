@extends('layouts.auth')
@section('title', 'Daftar')

@section('content')
    <h2 class="fw-bold mb-1">Daftar</h2>
    <p class="text-secondary mb-4">Akun aktif setelah disetujui admin.</p>

    <form method="POST" action="{{ route('register.proses') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label for="nama_user" class="form-label fw-semibold">Nama</label>
            <input id="nama_user" name="nama_user" value="{{ old('nama_user') }}" autocomplete="name" autofocus
                   class="form-control @error('nama_user') is-invalid @enderror">
            @error('nama_user')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Kata Sandi</label>
            <div class="input-group has-validation">
                <input type="password" id="password" name="password" placeholder="Min. 8 karakter" autocomplete="new-password"
                       class="form-control @error('password') is-invalid @enderror">
                <button type="button" class="btn btn-outline-secondary" data-toggle-password="password" title="Lihat kata sandi"><i class="bi bi-eye"></i></button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="nama_kelompok" class="form-label fw-semibold">Nama Kelompok Tani</label>
            <input id="nama_kelompok" name="nama_kelompok" value="{{ old('nama_kelompok') }}" autocomplete="off"
                   class="form-control @error('nama_kelompok') is-invalid @enderror">
            @error('nama_kelompok')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label for="id_desa" class="form-label fw-semibold">Desa</label>
            <select id="id_desa" name="id_desa" class="form-select @error('id_desa') is-invalid @enderror">
                <option value="">Pilih desa</option>
                @foreach ($desa->groupBy(fn ($d) => $d->kecamatan->nama_kecamatan) as $kecamatan => $daftar)
                    <optgroup label="Kec. {{ $kecamatan }}">
                        @foreach ($daftar as $d)
                            <option value="{{ $d->id_desa }}" @selected(old('id_desa') == $d->id_desa)>{{ $d->nama_desa }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            @error('id_desa')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-success btn-lg w-100">Daftar</button>
    </form>

    <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-success">Masuk</a></p>
@endsection

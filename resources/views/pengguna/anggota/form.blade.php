@extends('layouts.app')
@section('title', $anggota->exists ? 'Ubah Anggota' : 'Tambah Anggota')

@section('content')
    <div class="card card-ps" style="max-width: 760px">
        <div class="card-body">
            <form method="POST" action="{{ $anggota->exists ? route('pengguna.anggota.update', $anggota) : route('pengguna.anggota.store') }}">
                @csrf
                @if ($anggota->exists) @method('PUT') @endif
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK <small class="text-muted">(16 digit)</small></label>
                        <input name="nik" value="{{ old('nik', $anggota->nik) }}" class="form-control" maxlength="16" inputmode="numeric" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Anggota</label>
                        <input name="nama_anggota" value="{{ old('nama_anggota', $anggota->nama_anggota) }}" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input name="alamat" value="{{ old('alamat', $anggota->alamat) }}" class="form-control">
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jabatan</label>
                        <select name="jabatan" class="form-select">
                            @foreach ($jabatan as $j)
                                <option @selected(old('jabatan', $anggota->jabatan) === $j)>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input name="no_telepon" value="{{ old('no_telepon', $anggota->no_telepon) }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Bergabung</label>
                        <input type="date" name="tgl_bergabung" value="{{ old('tgl_bergabung', $anggota->tgl_bergabung?->format('Y-m-d')) }}" class="form-control">
                    </div>
                </div>
                <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('pengguna.anggota.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection

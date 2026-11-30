@extends('layouts.app')
@section('title', $lahan->exists ? 'Ubah Lahan' : 'Tambah Lahan')

@section('content')

    @if ($daftarAnggota->isEmpty())
        <div class="alert alert-warning">Tambahkan data anggota terlebih dahulu sebelum mencatat lahan.
            <a href="{{ route('pengguna.anggota.create') }}">Tambah anggota</a></div>
    @endif

    <div class="card card-ps" style="max-width: 760px">
        <div class="card-body">
            <form method="POST" action="{{ $lahan->exists ? route('pengguna.lahan.update', $lahan) : route('pengguna.lahan.store') }}">
                @csrf
                @if ($lahan->exists) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label">Pemilik Lahan (Anggota)</label>
                    <select name="id_anggota" class="form-select" required>
                        <option value="">-- Pilih anggota --</option>
                        @foreach ($daftarAnggota as $a)
                            <option value="{{ $a->id_anggota }}" @selected(old('id_anggota', $lahan->id_anggota) == $a->id_anggota)>{{ $a->nama_anggota }} ({{ $a->nik }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Luas Lahan (Ha)</label>
                        <input type="number" step="0.01" min="0.01" name="luas_hektar" value="{{ old('luas_hektar', $lahan->luas_hektar) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Tanam</label>
                        <input type="number" name="tahun_tanam" min="1950" max="{{ date('Y') }}" value="{{ old('tahun_tanam', $lahan->tahun_tanam) }}" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Bibit</label>
                        <select name="id_bibit" class="form-select">
                            <option value="">-- Pilih bibit --</option>
                            @foreach ($daftarBibit as $b)
                                <option value="{{ $b->id_bibit }}" @selected(old('id_bibit', $lahan->id_bibit) == $b->id_bibit)>{{ $b->nama_bibit }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Legalitas</label>
                        <select name="id_legalitas" class="form-select">
                            <option value="">-- Pilih status --</option>
                            @foreach ($daftarLegalitas as $s)
                                <option value="{{ $s->id_legalitas }}" @selected(old('id_legalitas', $lahan->id_legalitas) == $s->id_legalitas)>{{ $s->nama_status }} — {{ $s->keterangan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Lokasi Lahan</label>
                    <input name="lokasi_lahan" value="{{ old('lokasi_lahan', $lahan->lokasi_lahan) }}" class="form-control" placeholder="Contoh: Blok A-3, Dusun 2">
                </div>
                <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('pengguna.lahan.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection

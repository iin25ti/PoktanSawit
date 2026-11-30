@extends('layouts.app')
@section('title', 'Profil Kelompok Tani')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-ps">
                <div class="card-body">
                    <form method="POST" action="{{ route('pengguna.profil.update') }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Nama Kelompok Tani</label>
                            <input name="nama_kelompok" value="{{ old('nama_kelompok', $kelompok->nama_kelompok) }}" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Desa / Kecamatan</label>
                                @include('partials.opsi-desa', ['terpilih' => old('id_desa', $kelompok->id_desa)])
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Alamat Sekretariat</label>
                                <input name="alamat" value="{{ old('alamat', $kelompok->alamat) }}" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <label class="form-label">Nama Ketua</label>
                                <input name="nama_ketua" value="{{ old('nama_ketua', $kelompok->nama_ketua) }}" class="form-control" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tahun Berdiri</label>
                                <input type="number" name="tahun_berdiri" value="{{ old('tahun_berdiri', $kelompok->tahun_berdiri) }}" class="form-control" min="1950" max="{{ date('Y') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kontak</label>
                                <input name="kontak" value="{{ old('kontak', $kelompok->kontak) }}" class="form-control">
                            </div>
                        </div>
                        <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-ps">
                <div class="card-header">Status Kelompok</div>
                <div class="card-body">
                    <p class="mb-2">Verifikasi: @include('partials.badge-status', ['status' => $kelompok->status_verifikasi])</p>
                    <p class="mb-2">Diverifikasi: {{ tanggal($kelompok->diverifikasi_pada, 'd F Y') }}</p>
                    <p class="mb-0">Terdaftar sejak: {{ tanggal($kelompok->created_at, 'd F Y') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection

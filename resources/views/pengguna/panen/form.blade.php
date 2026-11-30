@extends('layouts.app')
@section('title', $panen->exists ? 'Ubah Catatan Panen' : 'Catat Hasil Panen')

@section('content')

    @if ($daftarLahan->isEmpty())
        <div class="alert alert-warning">Belum ada data lahan. <a href="{{ route('pengguna.lahan.create') }}">Tambah lahan</a> terlebih dahulu.</div>
    @endif

    <div class="card card-ps" style="max-width: 640px">
        <div class="card-body">
            <form method="POST" action="{{ $panen->exists ? route('pengguna.panen.update', $panen) : route('pengguna.panen.store') }}">
                @csrf
                @if ($panen->exists) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label">Lahan</label>
                    <select name="id_lahan" class="form-select" required>
                        <option value="">-- Pilih lahan --</option>
                        @foreach ($daftarLahan as $l)
                            <option value="{{ $l->id_lahan }}" @selected(old('id_lahan', $panen->id_lahan) == $l->id_lahan)>{{ $l->label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Panen</label>
                        <input type="date" name="tanggal_panen" max="{{ date('Y-m-d') }}" value="{{ old('tanggal_panen', $panen->tanggal_panen?->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah TBS (kg)</label>
                        <input type="number" step="0.01" min="0.01" name="jumlah_tbs_kg" value="{{ old('jumlah_tbs_kg', $panen->jumlah_tbs_kg) }}" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <input name="catatan" value="{{ old('catatan', $panen->catatan) }}" class="form-control" placeholder="Opsional">
                </div>
                <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('pengguna.panen.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection

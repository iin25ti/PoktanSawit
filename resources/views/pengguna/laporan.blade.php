@extends('layouts.app')
@section('title', 'Cetak & Ekspor Laporan')

@section('content')
    <p class="text-muted mb-4">{{ $kelompok->nama_kelompok }} — {{ $kelompok->wilayah }}</p>

    <div class="row g-4">
        @foreach ([
            ['anggota', 'Data Anggota', 'people', angka($ringkasan['anggota']).' anggota'],
            ['lahan', 'Data Lahan Sawit', 'tree', angka($ringkasan['lahan']).' lahan · '.angka($ringkasan['luas'], 2).' Ha'],
        ] as [$jenis, $judul, $ikon, $info])
            <div class="col-md-6 col-xl-4">
                <div class="card card-ps h-100">
                    <div class="card-body">
                        <h2 class="h5"><i class="bi bi-{{ $ikon }} text-success"></i> {{ $judul }}</h2>
                        <p class="text-muted">{{ $info }}</p>
                        <a href="{{ route('pengguna.laporan.export', [$jenis, 'pdf']) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                        <a href="{{ route('pengguna.laporan.export', [$jenis, 'excel']) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="col-md-12 col-xl-4">
            <div class="card card-ps h-100">
                <div class="card-body">
                    <h2 class="h5"><i class="bi bi-basket text-success"></i> Data Hasil Panen</h2>
                    <form method="GET" class="row g-2" id="formPanen">
                        <div class="col-6"><label class="form-label small mb-0">Dari</label><input type="date" name="dari" class="form-control form-control-sm"></div>
                        <div class="col-6"><label class="form-label small mb-0">Sampai</label><input type="date" name="sampai" class="form-control form-control-sm"></div>
                        <div class="col-12 mt-3">
                            <button formaction="{{ route('pengguna.laporan.export', ['panen', 'pdf']) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                            <button formaction="{{ route('pengguna.laporan.export', ['panen', 'excel']) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Excel</button>
                        </div>
                    </form>
                    <small class="text-muted">Kosongkan tanggal untuk seluruh periode.</small>
                </div>
            </div>
        </div>
    </div>
@endsection

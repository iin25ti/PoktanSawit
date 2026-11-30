@extends('layouts.app')
@section('title', 'Laporan & Ekspor')

@section('content')
    <div class="card card-ps mb-4">
        <div class="card-header"><h3 class="card-title">Filter Laporan</h3></div>
        <div class="card-body">
            <form method="GET" id="formLaporan" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small mb-0">Kecamatan</label>
                    <select name="id_kecamatan" class="form-select">
                        <option value="">Semua kecamatan</option>
                        @foreach ($daftarKecamatan as $kec)
                            <option value="{{ $kec->id_kecamatan }}" @selected(($filter['id_kecamatan'] ?? '') == $kec->id_kecamatan)>{{ $kec->nama_kecamatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-0">Kelompok Tani</label>
                    <select name="id_kelompok" class="form-select">
                        <option value="">Semua kelompok</option>
                        @foreach ($daftarKelompok as $kel)
                            <option value="{{ $kel->id_kelompok }}" @selected(($filter['id_kelompok'] ?? '') == $kel->id_kelompok)>{{ $kel->nama_kelompok }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-0">Panen dari</label>
                    <input type="date" name="dari" value="{{ $filter['dari'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-0">Panen sampai</label>
                    <input type="date" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-success w-100"><i class="bi bi-arrow-repeat"></i> Terapkan</button>
                </div>
            </form>
            <small class="text-secondary">Filter kecamatan/kelompok dipakai untuk laporan anggota, lahan, dan panen. Periode panen dipakai untuk rekap dan laporan panen.</small>
        </div>
    </div>

    <div class="card card-ps mb-4">
        <div class="card-header">
            <h3 class="card-title">Rekapitulasi per Wilayah</h3>
            <div class="card-tools">
                <button form="formLaporan" formaction="{{ route('admin.laporan.export', ['rekap', 'pdf']) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                <button form="formLaporan" formaction="{{ route('admin.laporan.export', ['rekap', 'excel']) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Excel</button>
            </div>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-ps table-hover">
                <thead><tr><th>Kecamatan</th><th>Kabupaten</th><th class="text-end">Kelompok</th><th class="text-end">Anggota</th><th class="text-end">Lahan</th><th class="text-end">Luas (Ha)</th><th class="text-end">Panen (kg TBS)</th></tr></thead>
                <tbody>
                @foreach ($rekap as $r)
                    <tr>
                        <td>{{ $r->kecamatan }}</td>
                        <td>{{ $r->kabupaten }}</td>
                        <td class="text-end">{{ $r->jumlah_kelompok }}</td>
                        <td class="text-end">{{ angka($r->jumlah_anggota) }}</td>
                        <td class="text-end">{{ angka($r->jumlah_lahan) }}</td>
                        <td class="text-end">{{ angka($r->luas_lahan, 2) }}</td>
                        <td class="text-end">{{ angka($r->total_panen) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot class="fw-bold">
                <tr>
                    <td colspan="2">Total</td>
                    <td class="text-end">{{ $rekap->sum('jumlah_kelompok') }}</td>
                    <td class="text-end">{{ angka($rekap->sum('jumlah_anggota')) }}</td>
                    <td class="text-end">{{ angka($rekap->sum('jumlah_lahan')) }}</td>
                    <td class="text-end">{{ angka($rekap->sum('luas_lahan'), 2) }}</td>
                    <td class="text-end">{{ angka($rekap->sum('total_panen')) }}</td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="row">
        @foreach (['kelompok' => ['Data Kelompok Tani', 'diagram-3'], 'anggota' => ['Data Anggota Petani', 'people'], 'lahan' => ['Data Lahan Sawit', 'tree'], 'panen' => ['Data Hasil Panen', 'basket']] as $jenis => [$judul, $ikon])
            <div class="col-md-6 col-xl-3">
                <div class="card card-ps mb-4">
                    <div class="card-body">
                        <h5><i class="bi bi-{{ $ikon }} text-success"></i> {{ $judul }}</h5>
                        <button form="formLaporan" formaction="{{ route('admin.laporan.export', [$jenis, 'pdf']) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                        <button form="formLaporan" formaction="{{ route('admin.laporan.export', [$jenis, 'excel']) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Excel</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

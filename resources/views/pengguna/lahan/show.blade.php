@extends('layouts.app')
@section('title', 'Detail Lahan')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('pengguna.lahan.index') }}">Lahan</a></li>@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="h4 mb-0">Lahan {{ $lahan->lokasi_lahan ?: '#'.$lahan->id_lahan }} — {{ $lahan->anggota->nama_anggota }}</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('pengguna.lahan.edit', $lahan) }}" class="btn btn-outline-success"><i class="bi bi-pencil"></i> Ubah</a>
            <a href="{{ route('pengguna.panen.create', ['lahan' => $lahan->id_lahan]) }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Catat Panen</a>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-ps">
                <div class="card-header">Informasi Lahan</div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>Pemilik</dt><dd><a href="{{ route('pengguna.anggota.show', $lahan->anggota) }}">{{ $lahan->anggota->nama_anggota }}</a></dd>
                        <dt>Luas</dt><dd>{{ angka($lahan->luas_hektar, 2) }} Ha</dd>
                        <dt>Tahun Tanam</dt><dd>{{ $lahan->tahun_tanam ?: '-' }}</dd>
                        <dt>Jenis Bibit</dt><dd>{{ $lahan->bibit->nama_bibit ?? '-' }}</dd>
                        <dt>Status Legalitas</dt><dd>{{ $lahan->legalitas->nama_status ?? '-' }}</dd>
                        <dt>Total Panen</dt><dd class="mb-0 fw-bold text-success">{{ angka($totalPanen) }} kg</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-ps">
                <div class="card-header">Riwayat Panen</div>
                <div class="table-responsive">
                    <table class="table table-ps mb-0">
                        <thead><tr><th>Tanggal</th><th>Jumlah TBS</th><th>Produktivitas</th><th>Catatan</th></tr></thead>
                        <tbody>
                        @forelse ($panen as $p)
                            <tr>
                                <td>{{ tanggal($p->tanggal_panen) }}</td>
                                <td>{{ angka($p->jumlah_tbs_kg) }} kg</td>
                                <td>{{ angka($p->jumlah_tbs_kg / max((float) $lahan->luas_hektar, 0.01)) }} kg/Ha</td>
                                <td>{{ $p->catatan ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada catatan panen.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-2">{{ $panen->links() }}</div>
        </div>
    </div>
@endsection

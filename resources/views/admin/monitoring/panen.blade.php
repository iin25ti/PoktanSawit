@extends('layouts.app')
@section('title', 'Monitoring Hasil Panen')

@section('content')
    <div class="card card-ps">
        <div class="card-header">
            <form class="d-flex flex-wrap gap-2 align-items-center" method="GET">
                <input name="q" value="{{ $filter['q'] ?? '' }}" class="form-control form-control-sm w-auto" placeholder="Cari nama / NIK ...">
                @include('admin.monitoring._filter-wilayah')
                <input type="date" name="dari" value="{{ $filter['dari'] ?? '' }}" class="form-control form-control-sm w-auto" title="Dari tanggal">
                <span class="small">s.d.</span>
                <input type="date" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="form-control form-control-sm w-auto" title="Sampai tanggal">
                <button class="btn btn-sm btn-outline-success"><i class="bi bi-funnel"></i> Filter</button>
                @if (array_filter($filter))<a href="{{ route('admin.monitoring.panen') }}" class="btn btn-sm btn-link">Reset</a>@endif
            </form>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-ps table-hover">
                <thead><tr><th>No</th><th>Tanggal</th><th>Anggota</th><th>Kelompok Tani</th><th>Kecamatan</th><th>Lahan</th><th>Jumlah TBS</th><th>Catatan</th></tr></thead>
                <tbody>
                @forelse ($panen as $p)
                    <tr>
                        <td>{{ $panen->firstItem() + $loop->index }}</td>
                        <td>{{ tanggal($p->tanggal_panen) }}</td>
                        <td>{{ $p->lahan->anggota->nama_anggota }}</td>
                        <td>{{ $p->lahan->anggota->kelompok->nama_kelompok }}</td>
                        <td>{{ $p->lahan->anggota->kelompok->desa->kecamatan->nama_kecamatan ?? '-' }}</td>
                        <td>{{ $p->lahan->lokasi_lahan ?: '#'.$p->id_lahan }} ({{ angka($p->lahan->luas_hektar, 2) }} Ha)</td>
                        <td>{{ angka($p->jumlah_tbs_kg) }} kg</td>
                        <td>{{ $p->catatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-4">Data tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">Total hasil panen sesuai filter: <strong>{{ angka($total) }} kg</strong> ({{ angka($total / 1000, 2) }} ton TBS)</div>
    </div>
    <div class="mt-3">{{ $panen->links() }}</div>
@endsection

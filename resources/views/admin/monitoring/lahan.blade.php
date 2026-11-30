@extends('layouts.app')
@section('title', 'Monitoring Lahan Sawit')

@section('content')
    <div class="card card-ps">
        <div class="card-header">
            <form class="d-flex flex-wrap gap-2" method="GET">
                <input name="q" value="{{ $filter['q'] ?? '' }}" class="form-control form-control-sm w-auto" placeholder="Cari pemilik / lokasi ...">
                @include('admin.monitoring._filter-wilayah')
                <select name="id_bibit" class="form-select form-select-sm w-auto">
                    <option value="">Semua bibit</option>
                    @foreach ($daftarBibit as $b)
                        <option value="{{ $b->id_bibit }}" @selected(($filter['id_bibit'] ?? '') == $b->id_bibit)>{{ $b->nama_bibit }}</option>
                    @endforeach
                </select>
                <select name="id_legalitas" class="form-select form-select-sm w-auto">
                    <option value="">Semua legalitas</option>
                    @foreach ($daftarLegalitas as $s)
                        <option value="{{ $s->id_legalitas }}" @selected(($filter['id_legalitas'] ?? '') == $s->id_legalitas)>{{ $s->nama_status }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-success"><i class="bi bi-funnel"></i> Filter</button>
                @if (array_filter($filter))<a href="{{ route('admin.monitoring.lahan') }}" class="btn btn-sm btn-link">Reset</a>@endif
            </form>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-ps table-hover">
                <thead><tr><th>No</th><th>Pemilik</th><th>Kelompok Tani</th><th>Lokasi</th><th>Luas</th><th>Tahun Tanam</th><th>Bibit</th><th>Legalitas</th><th>Total Panen</th></tr></thead>
                <tbody>
                @forelse ($lahan as $l)
                    <tr>
                        <td>{{ $lahan->firstItem() + $loop->index }}</td>
                        <td>{{ $l->anggota->nama_anggota }}</td>
                        <td>{{ $l->anggota->kelompok->nama_kelompok }}</td>
                        <td>{{ $l->lokasi_lahan ?: '-' }}</td>
                        <td>{{ angka($l->luas_hektar, 2) }} Ha</td>
                        <td>{{ $l->tahun_tanam ?: '-' }}</td>
                        <td>{{ $l->bibit->nama_bibit ?? '-' }}</td>
                        <td>{{ $l->legalitas->nama_status ?? '-' }}</td>
                        <td>{{ angka($l->panen_sum_jumlah_tbs_kg) }} kg</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-secondary py-4">Data tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">Total luas sesuai filter: <strong>{{ angka($totalLuas, 2) }} Ha</strong></div>
    </div>
    <div class="mt-3">{{ $lahan->links() }}</div>
@endsection

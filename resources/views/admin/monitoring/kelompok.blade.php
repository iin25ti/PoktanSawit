@extends('layouts.app')
@section('title', 'Monitoring Kelompok Tani')

@section('content')
    <div class="card card-ps">
        <div class="card-header">
            <form class="d-flex flex-wrap gap-2" method="GET">
                <input name="q" value="{{ $filter['q'] ?? '' }}" class="form-control form-control-sm w-auto" placeholder="Cari kelompok / ketua ...">
                @include('admin.monitoring._filter-wilayah', ['denganKelompok' => false])
                <select name="status" class="form-select form-select-sm w-auto">
                    <option value="">Semua status</option>
                    @foreach (['disetujui', 'menunggu', 'ditolak'] as $s)
                        <option value="{{ $s }}" @selected(($filter['status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-success"><i class="bi bi-funnel"></i> Filter</button>
                @if (array_filter($filter))<a href="{{ route('admin.monitoring.kelompok') }}" class="btn btn-sm btn-link">Reset</a>@endif
            </form>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-ps table-hover">
                <thead><tr><th>No</th><th>Kelompok Tani</th><th>Wilayah</th><th>Ketua</th><th>Anggota</th><th>Luas Lahan</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse ($kelompok as $k)
                    <tr>
                        <td>{{ $kelompok->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $k->nama_kelompok }}</td>
                        <td>{{ $k->wilayah }}</td>
                        <td>{{ $k->nama_ketua }}</td>
                        <td>{{ $k->anggota_count }}</td>
                        <td>{{ angka($k->lahan_sum_luas_hektar, 2) }} Ha</td>
                        <td>@include('partials.badge-status', ['status' => $k->status_verifikasi])</td>
                        <td><a href="{{ route('admin.monitoring.kelompok.show', $k) }}" class="btn btn-sm btn-outline-success">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-4">Data tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $kelompok->links() }}</div>
@endsection

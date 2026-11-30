@extends('layouts.app')
@section('title', 'Monitoring Anggota Petani')

@section('content')
    <div class="card card-ps">
        <div class="card-header">
            <form class="d-flex flex-wrap gap-2" method="GET">
                <input name="q" value="{{ $filter['q'] ?? '' }}" class="form-control form-control-sm w-auto" placeholder="Cari nama / NIK ...">
                @include('admin.monitoring._filter-wilayah')
                <select name="jabatan" class="form-select form-select-sm w-auto">
                    <option value="">Semua jabatan</option>
                    @foreach (\App\Http\Controllers\Pengguna\AnggotaController::JABATAN as $j)
                        <option @selected(($filter['jabatan'] ?? '') === $j)>{{ $j }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-success"><i class="bi bi-funnel"></i> Filter</button>
                @if (array_filter($filter))<a href="{{ route('admin.monitoring.anggota') }}" class="btn btn-sm btn-link">Reset</a>@endif
            </form>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-ps table-hover">
                <thead><tr><th>No</th><th>NIK</th><th>Nama</th><th>Kelompok Tani</th><th>Kecamatan</th><th>Jabatan</th><th>Lahan</th><th>Bergabung</th></tr></thead>
                <tbody>
                @forelse ($anggota as $a)
                    <tr>
                        <td>{{ $anggota->firstItem() + $loop->index }}</td>
                        <td>{{ $a->nik }}</td>
                        <td>{{ $a->nama_anggota }}</td>
                        <td><a href="{{ route('admin.monitoring.kelompok.show', $a->kelompok) }}">{{ $a->kelompok->nama_kelompok }}</a></td>
                        <td>{{ $a->kelompok->desa->kecamatan->nama_kecamatan ?? '-' }}</td>
                        <td>{{ $a->jabatan }}</td>
                        <td>{{ angka($a->lahan_sum_luas_hektar, 2) }} Ha ({{ $a->lahan_count }})</td>
                        <td>{{ tanggal($a->tgl_bergabung) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-4">Data tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $anggota->links() }}</div>
@endsection

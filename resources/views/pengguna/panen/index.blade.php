@extends('layouts.app')
@section('title', 'Hasil Panen')

@section('content')

    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex flex-wrap gap-2 align-items-center" method="GET">
            <input name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" style="max-width:200px" placeholder="Cari nama / NIK ...">
            <select name="id_lahan" class="form-select w-auto">
                <option value="">Semua lahan</option>
                @foreach ($daftarLahan as $l)
                    <option value="{{ $l->id_lahan }}" @selected(($filter['id_lahan'] ?? '') == $l->id_lahan)>{{ $l->label }}</option>
                @endforeach
            </select>
            <input type="date" name="dari" value="{{ $filter['dari'] ?? '' }}" class="form-control w-auto" title="Dari tanggal">
            <span>s.d.</span>
            <input type="date" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="form-control w-auto" title="Sampai tanggal">
            <button class="btn btn-outline-success"><i class="bi bi-funnel"></i> Filter</button>
            @if (array_filter($filter))<a href="{{ route('pengguna.panen.index') }}" class="btn btn-link">Reset</a>@endif
        </form>
        <a href="{{ route('pengguna.panen.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Catat Panen</a>
    </div>

    <div class="alert alert-light border-success-subtle py-2">
        Total hasil panen sesuai filter: <strong class="text-success">{{ angka($total) }} kg</strong> ({{ angka($total / 1000, 2) }} ton TBS)
    </div>

    <div class="card card-ps">
        <div class="card-body p-0 table-responsive">
        <table class="table table-ps table-hover">
            <thead><tr><th>No</th><th>Tanggal</th><th>Anggota</th><th>Lahan</th><th>Jumlah TBS</th><th>Catatan</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($panen as $p)
                <tr>
                    <td>{{ $panen->firstItem() + $loop->index }}</td>
                    <td>{{ tanggal($p->tanggal_panen) }}</td>
                    <td>{{ $p->lahan->anggota->nama_anggota }}</td>
                    <td>{{ $p->lahan->lokasi_lahan ?: '#'.$p->id_lahan }} ({{ angka($p->lahan->luas_hektar, 2) }} Ha)</td>
                    <td>{{ angka($p->jumlah_tbs_kg) }} kg</td>
                    <td>{{ $p->catatan ?: '-' }}</td>
                    <td class="aksi text-nowrap">
                        <a href="{{ route('pengguna.panen.edit', $p) }}">Ubah</a><span class="sep">|</span>
                        @include('partials.hapus', ['url' => route('pengguna.panen.destroy', $p)])
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada catatan panen.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
    <div class="mt-3">{{ $panen->links() }}</div>
@endsection

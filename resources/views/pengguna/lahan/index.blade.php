@extends('layouts.app')
@section('title', 'Data Lahan Sawit')

@section('content')

    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <input name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" style="min-width:220px" placeholder="Cari pemilik / lokasi ...">
            <select name="id_bibit" class="form-select w-auto">
                <option value="">Semua bibit</option>
                @foreach ($daftarBibit as $b)
                    <option value="{{ $b->id_bibit }}" @selected(($filter['id_bibit'] ?? '') == $b->id_bibit)>{{ $b->nama_bibit }}</option>
                @endforeach
            </select>
            <select name="id_legalitas" class="form-select w-auto">
                <option value="">Semua legalitas</option>
                @foreach ($daftarLegalitas as $s)
                    <option value="{{ $s->id_legalitas }}" @selected(($filter['id_legalitas'] ?? '') == $s->id_legalitas)>{{ $s->nama_status }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-success"><i class="bi bi-search"></i> Cari</button>
            @if (array_filter($filter))<a href="{{ route('pengguna.lahan.index') }}" class="btn btn-link">Reset</a>@endif
        </form>
        <a href="{{ route('pengguna.lahan.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah Lahan</a>
    </div>

    <div class="card card-ps">
        <div class="card-body p-0 table-responsive">
        <table class="table table-ps table-hover">
            <thead><tr><th>No</th><th>Pemilik</th><th>Lokasi</th><th>Luas</th><th>Tahun Tanam</th><th>Bibit</th><th>Legalitas</th><th>Total Panen</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($lahan as $l)
                <tr>
                    <td>{{ $lahan->firstItem() + $loop->index }}</td>
                    <td>{{ $l->anggota->nama_anggota }}</td>
                    <td>{{ $l->lokasi_lahan ?: '-' }}</td>
                    <td>{{ angka($l->luas_hektar, 2) }} Ha</td>
                    <td>{{ $l->tahun_tanam ?: '-' }}</td>
                    <td>{{ $l->bibit->nama_bibit ?? '-' }}</td>
                    <td>{{ $l->legalitas->nama_status ?? '-' }}</td>
                    <td>{{ angka($l->panen_sum_jumlah_tbs_kg) }} kg</td>
                    <td class="aksi text-nowrap">
                        <a href="{{ route('pengguna.lahan.show', $l) }}">Detail</a><span class="sep">|</span>
                        <a href="{{ route('pengguna.lahan.edit', $l) }}">Ubah</a><span class="sep">|</span>
                        @include('partials.hapus', ['url' => route('pengguna.lahan.destroy', $l), 'pesan' => 'Hapus lahan ini beserta catatan panennya?'])
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Data lahan tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
    <div class="mt-3">{{ $lahan->links() }}</div>
@endsection

@extends('layouts.app')
@section('title', 'Data Anggota Kelompok Tani')

@section('content')

    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <input name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" style="min-width:240px" placeholder="Cari nama / NIK ...">
            <select name="jabatan" class="form-select w-auto">
                <option value="">Semua jabatan</option>
                @foreach ($jabatan as $j)
                    <option @selected(($filter['jabatan'] ?? '') === $j)>{{ $j }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-success"><i class="bi bi-search"></i> Cari</button>
            @if (array_filter($filter))<a href="{{ route('pengguna.anggota.index') }}" class="btn btn-link">Reset</a>@endif
        </form>
        <a href="{{ route('pengguna.anggota.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah Anggota</a>
    </div>

    <div class="card card-ps">
        <div class="card-body p-0 table-responsive">
        <table class="table table-ps table-hover">
            <thead><tr><th>No</th><th>NIK</th><th>Nama Anggota</th><th>Jabatan</th><th>Luas Lahan</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($anggota as $a)
                <tr>
                    <td>{{ $anggota->firstItem() + $loop->index }}</td>
                    <td>{{ $a->nik }}</td>
                    <td>{{ $a->nama_anggota }}</td>
                    <td>{{ $a->jabatan }}</td>
                    <td>{{ angka($a->lahan_sum_luas_hektar, 2) }} Ha <small class="text-muted">({{ $a->lahan_count }} lahan)</small></td>
                    <td class="aksi text-nowrap">
                        <a href="{{ route('pengguna.anggota.show', $a) }}">Detail</a><span class="sep">|</span>
                        <a href="{{ route('pengguna.anggota.edit', $a) }}">Ubah</a><span class="sep">|</span>
                        @include('partials.hapus', ['url' => route('pengguna.anggota.destroy', $a), 'pesan' => 'Hapus anggota ini beserta seluruh data lahan & panennya?'])
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Data anggota tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
    <div class="mt-3">{{ $anggota->links() }}</div>
@endsection

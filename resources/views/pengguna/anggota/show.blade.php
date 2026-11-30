@extends('layouts.app')
@section('title', 'Detail Anggota')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('pengguna.anggota.index') }}">Anggota</a></li>@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 mb-0">{{ $anggota->nama_anggota }}</h2>
        <a href="{{ route('pengguna.anggota.edit', $anggota) }}" class="btn btn-outline-success"><i class="bi bi-pencil"></i> Ubah</a>
    </div>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-ps">
                <div class="card-header">Data Anggota</div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>NIK</dt><dd>{{ $anggota->nik }}</dd>
                        <dt>Jabatan</dt><dd>{{ $anggota->jabatan }}</dd>
                        <dt>Alamat</dt><dd>{{ $anggota->alamat ?: '-' }}</dd>
                        <dt>No. Telepon</dt><dd>{{ $anggota->no_telepon ?: '-' }}</dd>
                        <dt>Tanggal Bergabung</dt><dd>{{ tanggal($anggota->tgl_bergabung, 'd F Y') }}</dd>
                        <dt>Total Luas Lahan</dt><dd class="mb-0">{{ angka($anggota->lahan_sum_luas_hektar, 2) }} Ha</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-ps">
                <div class="card-header d-flex justify-content-between align-items-center">
                    Lahan Sawit
                    <a href="{{ route('pengguna.lahan.create', ['anggota' => $anggota->id_anggota]) }}" class="btn btn-sm btn-success"><i class="bi bi-plus-lg"></i> Tambah Lahan</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-ps mb-0">
                        <thead><tr><th>Lokasi</th><th>Luas</th><th>Tahun Tanam</th><th>Bibit</th><th>Legalitas</th><th></th></tr></thead>
                        <tbody>
                        @forelse ($anggota->lahan as $l)
                            <tr>
                                <td>{{ $l->lokasi_lahan ?: '-' }}</td>
                                <td>{{ angka($l->luas_hektar, 2) }} Ha</td>
                                <td>{{ $l->tahun_tanam ?: '-' }}</td>
                                <td>{{ $l->bibit->nama_bibit ?? '-' }}</td>
                                <td>{{ $l->legalitas->nama_status ?? '-' }}</td>
                                <td><a href="{{ route('pengguna.lahan.show', $l) }}">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data lahan.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

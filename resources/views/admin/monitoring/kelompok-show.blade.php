@extends('layouts.app')
@section('title', $kelompok->nama_kelompok)
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.monitoring.kelompok') }}">Kelompok Tani</a></li>@endsection

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">@include('partials.stat', ['nilai' => angka($ringkasan['anggota']), 'label' => 'Anggota', 'ikon' => 'people'])</div>
        <div class="col-lg-3 col-6">@include('partials.stat', ['nilai' => angka($ringkasan['luas'], 2).' Ha', 'label' => 'Luas Lahan ('.$ringkasan['lahan'].' lahan)', 'ikon' => 'tree', 'warna' => 'info'])</div>
        <div class="col-lg-3 col-6">@include('partials.stat', ['nilai' => angka($ringkasan['panen_total'] / 1000, 2).' ton', 'label' => 'Total Panen', 'ikon' => 'basket', 'warna' => 'primary'])</div>
        <div class="col-lg-3 col-6">@include('partials.stat', ['nilai' => angka($ringkasan['panen_bulan_ini'] / 1000, 2).' ton', 'label' => 'Panen Bulan Ini', 'ikon' => 'calendar-check', 'warna' => 'secondary'])</div>
    </div>
    <div class="row">
        <div class="col-lg-4">
            <div class="card card-ps mb-4">
                <div class="card-header"><h3 class="card-title">Profil Kelompok</h3></div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>Wilayah</dt><dd>{{ $kelompok->wilayah }}</dd>
                        <dt>Alamat</dt><dd>{{ $kelompok->alamat ?: '-' }}</dd>
                        <dt>Ketua</dt><dd>{{ $kelompok->nama_ketua }}</dd>
                        <dt>Tahun Berdiri</dt><dd>{{ $kelompok->tahun_berdiri ?: '-' }}</dd>
                        <dt>Kontak</dt><dd>{{ $kelompok->kontak ?: '-' }}</dd>
                        <dt>Akun Pengurus</dt><dd>{{ $kelompok->user->email }}</dd>
                        <dt>Status</dt><dd class="mb-0">@include('partials.badge-status', ['status' => $kelompok->status_verifikasi])</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-ps mb-4">
                <div class="card-header">
                    <h3 class="card-title">Anggota</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.monitoring.lahan', ['id_kelompok' => $kelompok->id_kelompok]) }}" class="btn btn-sm btn-outline-success">Lihat lahan</a>
                        <a href="{{ route('admin.monitoring.panen', ['id_kelompok' => $kelompok->id_kelompok]) }}" class="btn btn-sm btn-outline-success">Lihat panen</a>
                    </div>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-ps table-hover">
                        <thead><tr><th>NIK</th><th>Nama</th><th>Jabatan</th><th>Lahan</th></tr></thead>
                        <tbody>
                        @forelse ($anggota as $a)
                            <tr>
                                <td>{{ $a->nik }}</td>
                                <td>{{ $a->nama_anggota }}</td>
                                <td>{{ $a->jabatan }}</td>
                                <td>{{ angka($a->lahan_sum_luas_hektar, 2) }} Ha ({{ $a->lahan_count }})</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-3">Belum ada anggota.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{ $anggota->links() }}
        </div>
    </div>
@endsection

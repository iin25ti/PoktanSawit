@extends('layouts.app')
@section('title', 'Detail Pendaftaran')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.verifikasi.index') }}">Verifikasi</a></li>@endsection

@section('content')
    <div class="row">
        <div class="col-lg-7">
            <div class="card card-ps mb-4">
                <div class="card-header">
                    <h3 class="card-title">{{ $kelompok->nama_kelompok }}</h3>
                    <div class="card-tools">@include('partials.badge-status', ['status' => $kelompok->status_verifikasi])</div>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Desa / Kecamatan</dt><dd class="col-sm-8">{{ $kelompok->wilayah }}</dd>
                        <dt class="col-sm-4">Kabupaten</dt><dd class="col-sm-8">{{ $kelompok->desa->kecamatan->kabupaten ?? '-' }}</dd>
                        <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $kelompok->alamat ?: '-' }}</dd>
                        <dt class="col-sm-4">Nama Ketua</dt><dd class="col-sm-8">{{ $kelompok->nama_ketua }}</dd>
                        <dt class="col-sm-4">Tahun Berdiri</dt><dd class="col-sm-8">{{ $kelompok->tahun_berdiri ?: '-' }}</dd>
                        <dt class="col-sm-4">Kontak</dt><dd class="col-sm-8">{{ $kelompok->kontak ?: '-' }}</dd>
                        <dt class="col-sm-4">Tanggal Daftar</dt><dd class="col-sm-8">{{ tanggal($kelompok->created_at, 'd F Y H:i') }}</dd>
                        @if ($kelompok->diverifikasi_pada)
                            <dt class="col-sm-4">Diverifikasi</dt><dd class="col-sm-8">{{ tanggal($kelompok->diverifikasi_pada, 'd F Y H:i') }}</dd>
                        @endif
                        @if ($kelompok->alasan_penolakan)
                            <dt class="col-sm-4 text-danger">Alasan Penolakan</dt><dd class="col-sm-8">{{ $kelompok->alasan_penolakan }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
            <div class="card card-ps mb-4">
                <div class="card-header"><h3 class="card-title">Akun Pengurus</h3></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $kelompok->user->nama_user }}</dd>
                        <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $kelompok->user->email }}</dd>
                        <dt class="col-sm-4">No. Telepon</dt><dd class="col-sm-8">{{ $kelompok->user->no_telepon ?: '-' }}</dd>
                        <dt class="col-sm-4">Status Akun</dt><dd class="col-sm-8">@include('partials.badge-status', ['status' => $kelompok->user->status_akun])</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            @if ($kelompok->status_verifikasi !== 'disetujui')
                <div class="card card-outline card-success mb-4">
                    <div class="card-header"><h3 class="card-title">Setujui Pendaftaran</h3></div>
                    <div class="card-body">
                        <p class="text-secondary">Kelompok akan berstatus disetujui dan akun pengurus langsung aktif.</p>
                        <form method="POST" action="{{ route('admin.verifikasi.setujui', $kelompok) }}">@csrf @method('PATCH')
                            <button class="btn btn-success w-100"><i class="bi bi-check-circle"></i> Setujui</button>
                        </form>
                    </div>
                </div>
            @endif
            @if ($kelompok->status_verifikasi !== 'ditolak')
                <div class="card card-outline card-danger mb-4">
                    <div class="card-header"><h3 class="card-title">Tolak Pendaftaran</h3></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.verifikasi.tolak', $kelompok) }}">@csrf @method('PATCH')
                            <label class="form-label">Alasan penolakan</label>
                            <textarea name="alasan_penolakan" rows="3" class="form-control mb-3" required placeholder="Contoh: data ketua tidak sesuai dokumen">{{ old('alasan_penolakan') }}</textarea>
                            <button class="btn btn-outline-danger w-100"><i class="bi bi-x-circle"></i> Tolak</button>
                        </form>
                        @if ($kelompok->status_verifikasi === 'disetujui')
                            <small class="text-secondary d-block mt-2">Menolak kelompok yang sudah disetujui akan menonaktifkan akses pengurusnya.</small>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

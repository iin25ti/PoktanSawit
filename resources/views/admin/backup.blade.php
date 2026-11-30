@extends('layouts.app')
@section('title', 'Cadangan Data')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-ps mb-4">
                <div class="card-header">
                    <h3 class="card-title">File Cadangan</h3>
                    <div class="card-tools">
                        <form method="POST" action="{{ route('admin.backup.store') }}">@csrf
                            <button class="btn btn-sm btn-success"><i class="bi bi-database-add"></i> Buat Cadangan Sekarang</button>
                        </form>
                    </div>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-ps table-hover">
                        <thead><tr><th>Nama File</th><th>Ukuran</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                        @forelse ($files as $f)
                            <tr>
                                <td><i class="bi bi-filetype-sql text-success"></i> {{ $f->nama }}</td>
                                <td>{{ angka($f->ukuran / 1024, 1) }} KB</td>
                                <td>{{ $f->waktu->translatedFormat('d M Y H:i') }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.backup.download', $f->nama) }}" class="btn btn-sm btn-outline-success" title="Unduh"><i class="bi bi-download"></i></a>
                                    <form action="{{ route('admin.backup.restore') }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Pulihkan data dari {{ $f->nama }}? Data saat ini akan DIGANTI.')">@csrf
                                        <input type="hidden" name="nama_file" value="{{ $f->nama }}">
                                        <button class="btn btn-sm btn-outline-warning" title="Pulihkan"><i class="bi bi-arrow-counterclockwise"></i></button>
                                    </form>
                                    <form action="{{ route('admin.backup.destroy', $f->nama) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus file cadangan ini?')">@csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada file cadangan.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-outline card-warning mb-4">
                <div class="card-header"><h3 class="card-title">Pulihkan dari File</h3></div>
                <form method="POST" action="{{ route('admin.backup.restore') }}" enctype="multipart/form-data"
                      onsubmit="return confirm('Data saat ini akan DIGANTI dengan isi file. Lanjutkan?')">
                    @csrf
                    <div class="card-body">
                        <input type="file" name="file_sql" accept=".sql" class="form-control" required>
                        <small class="text-secondary">Hanya file .sql hasil fitur Cadangan Data PoktanSawit.</small>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-warning"><i class="bi bi-upload"></i> Unggah & Pulihkan</button>
                    </div>
                </form>
            </div>
            <div class="callout callout-info">
                <h5>Info</h5>
                <p class="mb-0 small">Cadangan berisi data pengguna, kelompok tani, anggota, lahan, panen, data master, dan log aktivitas.
                    File tersimpan di <code>storage/app/private/backups</code>.</p>
            </div>
        </div>
    </div>
@endsection

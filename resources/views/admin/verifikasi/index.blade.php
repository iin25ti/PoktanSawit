@extends('layouts.app')
@section('title', 'Verifikasi Kelompok Tani')

@section('content')
    <ul class="nav nav-pills mb-3">
        @foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'semua' => 'Semua'] as $s => $l)
            <li class="nav-item">
                <a class="nav-link {{ $status === $s ? 'active bg-success' : 'text-success' }}" href="{{ route('admin.verifikasi.index', ['status' => $s]) }}">
                    {{ $l }}
                    @if ($s !== 'semua')<span class="badge {{ $status === $s ? 'text-bg-light' : 'text-bg-secondary' }} ms-1">{{ $jumlah[$s] ?? 0 }}</span>@endif
                </a>
            </li>
        @endforeach
    </ul>

    <div class="card card-ps">
        <div class="card-body p-0 table-responsive">
            <table class="table table-ps table-hover">
                <thead><tr><th>No</th><th>Kelompok Tani</th><th>Wilayah</th><th>Ketua</th><th>Akun Pengurus</th><th>Tgl Daftar</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse ($kelompok as $k)
                    <tr>
                        <td>{{ $kelompok->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $k->nama_kelompok }}</td>
                        <td>{{ $k->wilayah }}</td>
                        <td>{{ $k->nama_ketua }}</td>
                        <td>{{ $k->user->email }}</td>
                        <td>{{ tanggal($k->created_at) }}</td>
                        <td>@include('partials.badge-status', ['status' => $k->status_verifikasi])</td>
                        <td><a href="{{ route('admin.verifikasi.show', $k) }}" class="btn btn-sm btn-success">{{ $k->status_verifikasi === 'menunggu' ? 'Verifikasi' : 'Detail' }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $kelompok->links() }}</div>
@endsection

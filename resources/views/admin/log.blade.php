@extends('layouts.app')
@section('title', 'Log Aktivitas')

@section('content')
    <div class="card card-ps">
        <div class="card-header">
            <form class="d-flex flex-wrap gap-2 align-items-center" method="GET">
                <input name="q" value="{{ $filter['q'] ?? '' }}" class="form-control form-control-sm w-auto" placeholder="Cari aktivitas / pengguna ...">
                <select name="role" class="form-select form-select-sm w-auto">
                    <option value="">Semua peran</option>
                    <option value="pengguna" @selected(($filter['role'] ?? '') === 'pengguna')>Pengguna</option>
                    <option value="super_admin" @selected(($filter['role'] ?? '') === 'super_admin')>Super Admin</option>
                </select>
                <input type="date" name="dari" value="{{ $filter['dari'] ?? '' }}" class="form-control form-control-sm w-auto">
                <span class="small">s.d.</span>
                <input type="date" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="form-control form-control-sm w-auto">
                <button class="btn btn-sm btn-outline-success"><i class="bi bi-funnel"></i> Filter</button>
                @if (array_filter($filter))<a href="{{ route('admin.log.index') }}" class="btn btn-sm btn-link">Reset</a>@endif
            </form>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-ps table-hover table-sm">
                <thead><tr><th>Waktu</th><th>Pengguna</th><th>Peran</th><th>Aktivitas</th><th>IP</th></tr></thead>
                <tbody>
                @forelse ($log as $l)
                    <tr>
                        <td class="text-nowrap">{{ tanggal($l->waktu, 'd M Y H:i:s') }}</td>
                        <td>{{ $l->user->nama_user ?? '(akun dihapus)' }}<br><small class="text-secondary">{{ $l->user->email ?? '' }}</small></td>
                        <td>{{ $l->user ? ($l->user->isSuperAdmin() ? 'Super Admin' : 'Pengguna') : '-' }}</td>
                        <td>{{ $l->aktivitas }}</td>
                        <td><small>{{ $l->ip_address }}</small></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada log aktivitas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $log->links() }}</div>
@endsection

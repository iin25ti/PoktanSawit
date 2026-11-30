@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
    <div class="card card-ps">
        <div class="card-header">
            <form class="d-flex flex-wrap gap-2" method="GET">
                <input name="q" value="{{ $filter['q'] ?? '' }}" class="form-control form-control-sm w-auto" placeholder="Cari nama / email ...">
                <select name="role" class="form-select form-select-sm w-auto">
                    <option value="">Semua peran</option>
                    <option value="pengguna" @selected(($filter['role'] ?? '') === 'pengguna')>Pengguna</option>
                    <option value="super_admin" @selected(($filter['role'] ?? '') === 'super_admin')>Super Admin</option>
                </select>
                <select name="status_akun" class="form-select form-select-sm w-auto">
                    <option value="">Semua status</option>
                    @foreach (['aktif', 'menunggu', 'nonaktif'] as $s)
                        <option value="{{ $s }}" @selected(($filter['status_akun'] ?? '') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-success"><i class="bi bi-search"></i> Cari</button>
                @if (array_filter($filter))<a href="{{ route('admin.pengguna.index') }}" class="btn btn-sm btn-link">Reset</a>@endif
                <a href="{{ route('admin.pengguna.create') }}" class="btn btn-sm btn-success ms-auto"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
            </form>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-ps table-hover">
                <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Peran</th><th>Kelompok Tani</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td>{{ $u->nama_user }}<br><small class="text-secondary">{{ $u->no_telepon }}</small></td>
                        <td>{{ $u->email }}</td>
                        <td>{!! $u->isSuperAdmin() ? '<span class="badge text-bg-dark">Super Admin</span>' : '<span class="badge text-bg-light border">Pengguna</span>' !!}</td>
                        <td>{{ $u->kelompokTani->nama_kelompok ?? '-' }}</td>
                        <td>@include('partials.badge-status', ['status' => $u->status_akun])</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.pengguna.edit', $u) }}" class="btn btn-sm btn-outline-secondary" title="Ubah"><i class="bi bi-pencil"></i></a>
                            @unless ($u->is(auth()->user()))
                                <form action="{{ route('admin.pengguna.status', $u) }}" method="POST" class="d-inline">@csrf @method('PATCH')
                                    <button class="btn btn-sm {{ $u->status_akun === 'aktif' ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                            title="{{ $u->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="bi bi-{{ $u->status_akun === 'aktif' ? 'pause-circle' : 'play-circle' }}"></i>
                                    </button>
                                </form>
                            @endunless
                            <form action="{{ route('admin.pengguna.reset', $u) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Atur ulang kata sandi {{ $u->email }}?')">@csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-info" title="Reset kata sandi"><i class="bi bi-key"></i></button>
                            </form>
                            @unless ($u->is(auth()->user()))
                                <form action="{{ route('admin.pengguna.destroy', $u) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus akun ini? Data kelompok tani miliknya juga akan terhapus.')">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-4">Pengguna tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
@endsection

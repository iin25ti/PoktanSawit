@extends('layouts.app')
@section('title', 'Data Master: '.$cfg['judul'])

@section('content')
    @php($kolomUtama = array_key_first($cfg['kolom']))
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-ps mb-4">
                <div class="card-header">
                    <form class="d-flex gap-2" method="GET" action="{{ route('admin.master.index', $jenis) }}">
                        <input name="q" value="{{ request('q') }}" class="form-control form-control-sm w-auto" placeholder="Cari {{ strtolower($cfg['kolom'][$kolomUtama]) }} ...">
                        <button class="btn btn-sm btn-outline-success"><i class="bi bi-search"></i></button>
                    </form>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-ps table-hover">
                        <thead>
                        <tr>
                            <th>No</th>
                            @foreach ($cfg['kolom'] as $label)<th>{{ $label }}</th>@endforeach
                            <th class="text-end">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($data as $d)
                            <tr @class(['table-warning' => $item && $item->getKey() === $d->getKey()])>
                                <td>{{ $data->firstItem() + $loop->index }}</td>
                                @foreach ($cfg['kolom'] as $field => $label)
                                    <td>{{ $field === 'id_kecamatan' ? ($d->kecamatan->nama_kecamatan ?? '-') : ($d->$field ?: '-') }}</td>
                                @endforeach
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.master.edit', [$jenis, $d->getKey()]) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.master.destroy', [$jenis, $d->getKey()]) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ count($cfg['kolom']) + 2 }}" class="text-center text-secondary py-4">Belum ada data.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{ $data->links() }}
        </div>
        <div class="col-lg-4">
            <div class="card card-outline card-success">
                <div class="card-header"><h3 class="card-title">{{ $item ? 'Ubah' : 'Tambah' }} {{ $cfg['judul'] }}</h3></div>
                <form method="POST" action="{{ $item ? route('admin.master.update', [$jenis, $item->getKey()]) : route('admin.master.store', $jenis) }}">
                    @csrf
                    @if ($item) @method('PUT') @endif
                    <div class="card-body">
                        @foreach ($cfg['kolom'] as $field => $label)
                            <div class="mb-3">
                                <label class="form-label">{{ $label }}</label>
                                @if ($field === 'id_kecamatan')
                                    <select name="id_kecamatan" class="form-select" required>
                                        <option value="">-- Pilih kecamatan --</option>
                                        @foreach ($daftarKecamatan as $kec)
                                            <option value="{{ $kec->id_kecamatan }}" @selected(old('id_kecamatan', $item?->id_kecamatan) == $kec->id_kecamatan)>{{ $kec->nama_kecamatan }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input name="{{ $field }}" value="{{ old($field, $item?->$field) }}" class="form-control" @required($field === $kolomUtama)>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
                        @if ($item)<a href="{{ route('admin.master.index', $jenis) }}" class="btn btn-link">Batal</a>@endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

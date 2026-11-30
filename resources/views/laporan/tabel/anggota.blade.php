<table>
    <thead>
    <tr>
        <th>No</th><th>NIK</th><th>Nama Anggota</th>
        @if ($tampilKelompok)<th>Kelompok Tani</th><th>Kecamatan</th>@endif
        <th>Jabatan</th><th>Alamat</th><th>No. Telepon</th><th>Tgl Bergabung</th><th>Jumlah Lahan</th><th>Luas Lahan (Ha)</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($rows as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->nik }}</td>
            <td>{{ $r->nama_anggota }}</td>
            @if ($tampilKelompok)<td>{{ $r->kelompok->nama_kelompok }}</td><td>{{ $r->kelompok->desa->kecamatan->nama_kecamatan ?? '-' }}</td>@endif
            <td>{{ $r->jabatan }}</td>
            <td>{{ $r->alamat }}</td>
            <td>{{ $r->no_telepon }}</td>
            <td>{{ $r->tgl_bergabung?->format('d-m-Y') }}</td>
            <td class="kanan">{{ $r->lahan_count }}</td>
            <td class="kanan">{{ number_format((float) $r->lahan_sum_luas_hektar, 2, ',', '.') }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr>
        <td colspan="{{ $tampilKelompok ? 9 : 7 }}">Total {{ $rows->count() }} anggota</td>
        <td class="kanan">{{ $rows->sum('lahan_count') }}</td>
        <td class="kanan">{{ number_format((float) $rows->sum('lahan_sum_luas_hektar'), 2, ',', '.') }}</td>
    </tr>
    </tfoot>
</table>

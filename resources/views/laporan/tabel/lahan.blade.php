<table>
    <thead>
    <tr>
        <th>No</th><th>Pemilik</th><th>NIK</th>
        @if ($tampilKelompok)<th>Kelompok Tani</th><th>Kecamatan</th>@endif
        <th>Lokasi</th><th>Luas (Ha)</th><th>Tahun Tanam</th><th>Jenis Bibit</th><th>Legalitas</th><th>Total Panen (kg)</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($rows as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->anggota->nama_anggota }}</td>
            <td>{{ $r->anggota->nik }}</td>
            @if ($tampilKelompok)<td>{{ $r->anggota->kelompok->nama_kelompok }}</td><td>{{ $r->anggota->kelompok->desa->kecamatan->nama_kecamatan ?? '-' }}</td>@endif
            <td>{{ $r->lokasi_lahan }}</td>
            <td class="kanan">{{ number_format((float) $r->luas_hektar, 2, ',', '.') }}</td>
            <td>{{ $r->tahun_tanam }}</td>
            <td>{{ $r->bibit->nama_bibit ?? '-' }}</td>
            <td>{{ $r->legalitas->nama_status ?? '-' }}</td>
            <td class="kanan">{{ number_format((float) $r->panen_sum_jumlah_tbs_kg, 0, ',', '.') }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr>
        <td colspan="{{ $tampilKelompok ? 6 : 4 }}">Total {{ $rows->count() }} lahan</td>
        <td class="kanan">{{ number_format((float) $rows->sum('luas_hektar'), 2, ',', '.') }}</td>
        <td colspan="3"></td>
        <td class="kanan">{{ number_format((float) $rows->sum('panen_sum_jumlah_tbs_kg'), 0, ',', '.') }}</td>
    </tr>
    </tfoot>
</table>

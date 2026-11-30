<table>
    <thead>
    <tr>
        <th>No</th><th>Tanggal Panen</th><th>Anggota</th>
        @if ($tampilKelompok)<th>Kelompok Tani</th><th>Kecamatan</th>@endif
        <th>Lokasi Lahan</th><th>Luas (Ha)</th><th>Jumlah TBS (kg)</th><th>Catatan</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($rows as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->tanggal_panen->format('d-m-Y') }}</td>
            <td>{{ $r->lahan->anggota->nama_anggota }}</td>
            @if ($tampilKelompok)<td>{{ $r->lahan->anggota->kelompok->nama_kelompok }}</td><td>{{ $r->lahan->anggota->kelompok->desa->kecamatan->nama_kecamatan ?? '-' }}</td>@endif
            <td>{{ $r->lahan->lokasi_lahan }}</td>
            <td class="kanan">{{ number_format((float) $r->lahan->luas_hektar, 2, ',', '.') }}</td>
            <td class="kanan">{{ number_format((float) $r->jumlah_tbs_kg, 0, ',', '.') }}</td>
            <td>{{ $r->catatan }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr>
        <td colspan="{{ $tampilKelompok ? 7 : 5 }}">Total {{ $rows->count() }} catatan panen</td>
        <td class="kanan">{{ number_format((float) $rows->sum('jumlah_tbs_kg'), 0, ',', '.') }}</td>
        <td></td>
    </tr>
    </tfoot>
</table>

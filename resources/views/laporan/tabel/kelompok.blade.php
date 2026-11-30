<table>
    <thead>
    <tr><th>No</th><th>Nama Kelompok</th><th>Ketua</th><th>Desa</th><th>Kecamatan</th><th>Tahun Berdiri</th><th>Kontak</th><th>Jumlah Anggota</th><th>Luas Lahan (Ha)</th></tr>
    </thead>
    <tbody>
    @foreach ($rows as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->nama_kelompok }}</td>
            <td>{{ $r->nama_ketua }}</td>
            <td>{{ $r->desa->nama_desa ?? '-' }}</td>
            <td>{{ $r->desa->kecamatan->nama_kecamatan ?? '-' }}</td>
            <td>{{ $r->tahun_berdiri }}</td>
            <td>{{ $r->kontak }}</td>
            <td class="kanan">{{ $r->anggota_count }}</td>
            <td class="kanan">{{ number_format((float) $r->lahan_sum_luas_hektar, 2, ',', '.') }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr>
        <td colspan="7">Total {{ $rows->count() }} kelompok tani</td>
        <td class="kanan">{{ $rows->sum('anggota_count') }}</td>
        <td class="kanan">{{ number_format((float) $rows->sum('lahan_sum_luas_hektar'), 2, ',', '.') }}</td>
    </tr>
    </tfoot>
</table>

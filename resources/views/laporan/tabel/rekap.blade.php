<table>
    <thead>
    <tr><th>No</th><th>Kecamatan</th><th>Kabupaten</th><th>Kelompok Tani</th><th>Anggota</th><th>Jumlah Lahan</th><th>Luas Lahan (Ha)</th><th>Hasil Panen (kg TBS)</th></tr>
    </thead>
    <tbody>
    @foreach ($rows as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->kecamatan }}</td>
            <td>{{ $r->kabupaten }}</td>
            <td class="kanan">{{ $r->jumlah_kelompok }}</td>
            <td class="kanan">{{ $r->jumlah_anggota }}</td>
            <td class="kanan">{{ $r->jumlah_lahan }}</td>
            <td class="kanan">{{ number_format($r->luas_lahan, 2, ',', '.') }}</td>
            <td class="kanan">{{ number_format($r->total_panen, 0, ',', '.') }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr>
        <td colspan="3">Total</td>
        <td class="kanan">{{ $rows->sum('jumlah_kelompok') }}</td>
        <td class="kanan">{{ $rows->sum('jumlah_anggota') }}</td>
        <td class="kanan">{{ $rows->sum('jumlah_lahan') }}</td>
        <td class="kanan">{{ number_format($rows->sum('luas_lahan'), 2, ',', '.') }}</td>
        <td class="kanan">{{ number_format($rows->sum('total_panen'), 0, ',', '.') }}</td>
    </tr>
    </tfoot>
</table>

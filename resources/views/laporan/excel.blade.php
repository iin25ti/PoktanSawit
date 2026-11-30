{{-- Ekspor Excel: Laravel Excel membaca tabel HTML ini (FromView) --}}
<table>
    <tr><td><strong>PoktanSawit — {{ $judul }}</strong></td></tr>
    <tr><td>{{ $subjudul }}</td></tr>
    <tr><td>Dicetak: {{ $dicetak }}</td></tr>
    <tr><td></td></tr>
</table>
@include('laporan.tabel.'.$jenis)

{{-- Filter kecamatan & kelompok untuk halaman monitoring --}}
<select name="id_kecamatan" class="form-select form-select-sm w-auto">
    <option value="">Semua kecamatan</option>
    @foreach ($daftarKecamatan as $kec)
        <option value="{{ $kec->id_kecamatan }}" @selected(($filter['id_kecamatan'] ?? '') == $kec->id_kecamatan)>{{ $kec->nama_kecamatan }}</option>
    @endforeach
</select>
@if ($denganKelompok ?? true)
    <select name="id_kelompok" class="form-select form-select-sm w-auto">
        <option value="">Semua kelompok</option>
        @foreach ($daftarKelompok as $kel)
            <option value="{{ $kel->id_kelompok }}" @selected(($filter['id_kelompok'] ?? '') == $kel->id_kelompok)>{{ $kel->nama_kelompok }}</option>
        @endforeach
    </select>
@endif

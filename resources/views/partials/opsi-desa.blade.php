{{-- Dropdown desa dikelompokkan per kecamatan. Parameter: $desa, $terpilih --}}
<select name="id_desa" class="form-select" required>
    <option value="">-- Pilih desa --</option>
    @foreach ($desa->groupBy(fn ($d) => $d->kecamatan->nama_kecamatan) as $kecamatan => $daftar)
        <optgroup label="Kec. {{ $kecamatan }}">
            @foreach ($daftar as $d)
                <option value="{{ $d->id_desa }}" @selected((string) $terpilih === (string) $d->id_desa)>{{ $d->nama_desa }}</option>
            @endforeach
        </optgroup>
    @endforeach
</select>

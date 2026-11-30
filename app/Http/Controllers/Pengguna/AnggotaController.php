<?php

namespace App\Http\Controllers\Pengguna;

use App\Models\AnggotaTani;
use App\Models\LogAktivitas;
use App\Services\DataQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * U-04 Kelola Data Anggota Petani (+ U-07 pencarian & filter).
 */
class AnggotaController extends BasePenggunaController
{
    public const JABATAN = ['Ketua', 'Sekretaris', 'Bendahara', 'Anggota'];

    public function index(Request $request)
    {
        $filter = $request->only('q', 'jabatan');
        $anggota = DataQuery::anggota($filter, $this->kelompok()->id_kelompok)->paginate(10)->withQueryString();

        return view('pengguna.anggota.index', ['anggota' => $anggota, 'filter' => $filter, 'jabatan' => self::JABATAN]);
    }

    public function create()
    {
        return view('pengguna.anggota.form', ['anggota' => new AnggotaTani(['jabatan' => 'Anggota']), 'jabatan' => self::JABATAN]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['id_kelompok'] = $this->kelompok()->id_kelompok;
        $anggota = AnggotaTani::create($data);
        LogAktivitas::catat('Menambah anggota "'.$anggota->nama_anggota.'"');

        return redirect()->route('pengguna.anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(AnggotaTani $anggota)
    {
        $this->pastikanMilik($anggota->id_kelompok);
        $anggota->load(['lahan.bibit', 'lahan.legalitas'])->loadSum('lahan', 'luas_hektar');

        return view('pengguna.anggota.show', compact('anggota'));
    }

    public function edit(AnggotaTani $anggota)
    {
        $this->pastikanMilik($anggota->id_kelompok);

        return view('pengguna.anggota.form', ['anggota' => $anggota, 'jabatan' => self::JABATAN]);
    }

    public function update(Request $request, AnggotaTani $anggota)
    {
        $this->pastikanMilik($anggota->id_kelompok);
        $anggota->update($this->validasi($request, $anggota));
        LogAktivitas::catat('Mengubah data anggota "'.$anggota->nama_anggota.'"');

        return redirect()->route('pengguna.anggota.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(AnggotaTani $anggota)
    {
        $this->pastikanMilik($anggota->id_kelompok);
        $nama = $anggota->nama_anggota;
        $anggota->delete();
        LogAktivitas::catat('Menghapus anggota "'.$nama.'"');

        return redirect()->route('pengguna.anggota.index')->with('success', 'Anggota berhasil dihapus beserta data lahannya.');
    }

    private function validasi(Request $request, ?AnggotaTani $anggota = null): array
    {
        return $request->validate([
            'nik' => ['required', 'digits:16', Rule::unique('anggota_tani', 'nik')->ignore($anggota?->id_anggota, 'id_anggota')],
            'nama_anggota' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'jabatan' => ['required', Rule::in(self::JABATAN)],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'tgl_bergabung' => ['nullable', 'date', 'before_or_equal:today'],
        ]);
    }
}

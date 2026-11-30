<?php

namespace App\Http\Controllers\Pengguna;

use App\Models\Desa;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

/**
 * U-03 Kelola Profil Kelompok Tani.
 */
class ProfilKelompokController extends BasePenggunaController
{
    public function edit()
    {
        $kelompok = $this->kelompok();
        $desa = Desa::with('kecamatan')->get()->sortBy(fn ($d) => $d->kecamatan->nama_kecamatan.$d->nama_desa);

        return view('pengguna.profil', compact('kelompok', 'desa'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_kelompok' => ['required', 'string', 'max:150'],
            'id_desa' => ['required', 'exists:desa,id_desa'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'nama_ketua' => ['required', 'string', 'max:100'],
            'tahun_berdiri' => ['nullable', 'integer', 'min:1950', 'max:'.date('Y')],
            'kontak' => ['nullable', 'string', 'max:20'],
        ]);

        $this->kelompok()->update($data);
        LogAktivitas::catat('Memperbarui profil kelompok tani');

        return back()->with('success', 'Profil kelompok berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers\Pengguna;

use App\Models\AnggotaTani;
use App\Models\JenisBibit;
use App\Models\LahanSawit;
use App\Models\LogAktivitas;
use App\Models\StatusLegalitas;
use App\Services\DataQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * U-05 Kelola Data Lahan Sawit (+ U-07 pencarian & filter).
 */
class LahanController extends BasePenggunaController
{
    public function index(Request $request)
    {
        $filter = $request->only('q', 'id_bibit', 'id_legalitas');
        $lahan = DataQuery::lahan($filter, $this->kelompok()->id_kelompok)->paginate(10)->withQueryString();

        return view('pengguna.lahan.index', array_merge($this->referensi(), compact('lahan', 'filter')));
    }

    public function create(Request $request)
    {
        $lahan = new LahanSawit(['id_anggota' => $request->integer('anggota') ?: null]);

        return view('pengguna.lahan.form', array_merge($this->referensi(), compact('lahan')));
    }

    public function store(Request $request)
    {
        $lahan = LahanSawit::create($this->validasi($request));
        LogAktivitas::catat('Menambah lahan '.$lahan->luas_hektar.' Ha milik "'.$lahan->anggota->nama_anggota.'"');

        return redirect()->route('pengguna.lahan.index')->with('success', 'Data lahan berhasil ditambahkan.');
    }

    public function show(LahanSawit $lahan)
    {
        $this->pastikanMilik($lahan->anggota->id_kelompok);
        $lahan->load(['anggota', 'bibit', 'legalitas']);
        $panen = $lahan->panen()->orderByDesc('tanggal_panen')->paginate(10);
        $totalPanen = $lahan->panen()->sum('jumlah_tbs_kg');

        return view('pengguna.lahan.show', compact('lahan', 'panen', 'totalPanen'));
    }

    public function edit(LahanSawit $lahan)
    {
        $this->pastikanMilik($lahan->anggota->id_kelompok);

        return view('pengguna.lahan.form', array_merge($this->referensi(), compact('lahan')));
    }

    public function update(Request $request, LahanSawit $lahan)
    {
        $this->pastikanMilik($lahan->anggota->id_kelompok);
        $lahan->update($this->validasi($request));
        LogAktivitas::catat('Mengubah data lahan #'.$lahan->id_lahan);

        return redirect()->route('pengguna.lahan.index')->with('success', 'Data lahan berhasil diperbarui.');
    }

    public function destroy(LahanSawit $lahan)
    {
        $this->pastikanMilik($lahan->anggota->id_kelompok);
        $lahan->delete();
        LogAktivitas::catat('Menghapus data lahan #'.$lahan->id_lahan);

        return redirect()->route('pengguna.lahan.index')->with('success', 'Data lahan berhasil dihapus.');
    }

    private function referensi(): array
    {
        return [
            'daftarAnggota' => AnggotaTani::where('id_kelompok', $this->kelompok()->id_kelompok)->orderBy('nama_anggota')->get(),
            'daftarBibit' => JenisBibit::orderBy('nama_bibit')->get(),
            'daftarLegalitas' => StatusLegalitas::orderBy('nama_status')->get(),
        ];
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'id_anggota' => ['required', Rule::exists('anggota_tani', 'id_anggota')->where('id_kelompok', $this->kelompok()->id_kelompok)],
            'luas_hektar' => ['required', 'numeric', 'min:0.01', 'max:999999'],
            'tahun_tanam' => ['nullable', 'integer', 'min:1950', 'max:'.date('Y')],
            'id_bibit' => ['nullable', 'exists:jenis_bibit,id_bibit'],
            'id_legalitas' => ['nullable', 'exists:status_legalitas,id_legalitas'],
            'lokasi_lahan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Pengguna;

use App\Models\HasilPanen;
use App\Models\LahanSawit;
use App\Models\LogAktivitas;
use App\Services\DataQuery;
use Illuminate\Http\Request;

/**
 * U-06 Pencatatan Hasil Panen (+ U-07 filter periode).
 */
class PanenController extends BasePenggunaController
{
    public function index(Request $request)
    {
        $filter = $request->only('q', 'dari', 'sampai', 'id_lahan');
        $query = DataQuery::panen($filter, $this->kelompok()->id_kelompok);
        $total = (clone $query)->reorder()->sum('jumlah_tbs_kg');
        $panen = $query->paginate(15)->withQueryString();

        return view('pengguna.panen.index', [
            'panen' => $panen,
            'filter' => $filter,
            'total' => $total,
            'daftarLahan' => $this->daftarLahan(),
        ]);
    }

    public function create(Request $request)
    {
        $panen = new HasilPanen([
            'id_lahan' => $request->integer('lahan') ?: null,
            'tanggal_panen' => now(),
        ]);

        return view('pengguna.panen.form', ['panen' => $panen, 'daftarLahan' => $this->daftarLahan()]);
    }

    public function store(Request $request)
    {
        $panen = HasilPanen::create($this->validasi($request));
        LogAktivitas::catat('Mencatat hasil panen '.$panen->jumlah_tbs_kg.' kg (lahan #'.$panen->id_lahan.')');

        return redirect()->route('pengguna.panen.index')->with('success', 'Hasil panen berhasil dicatat.');
    }

    public function edit(HasilPanen $panen)
    {
        $this->pastikanMilik($panen->lahan->anggota->id_kelompok);

        return view('pengguna.panen.form', ['panen' => $panen, 'daftarLahan' => $this->daftarLahan()]);
    }

    public function update(Request $request, HasilPanen $panen)
    {
        $this->pastikanMilik($panen->lahan->anggota->id_kelompok);
        $panen->update($this->validasi($request));
        LogAktivitas::catat('Mengubah catatan panen #'.$panen->id_panen);

        return redirect()->route('pengguna.panen.index')->with('success', 'Catatan panen berhasil diperbarui.');
    }

    public function destroy(HasilPanen $panen)
    {
        $this->pastikanMilik($panen->lahan->anggota->id_kelompok);
        $panen->delete();
        LogAktivitas::catat('Menghapus catatan panen #'.$panen->id_panen);

        return redirect()->route('pengguna.panen.index')->with('success', 'Catatan panen berhasil dihapus.');
    }

    private function daftarLahan()
    {
        return LahanSawit::with('anggota')
            ->whereHas('anggota', fn ($a) => $a->where('id_kelompok', $this->kelompok()->id_kelompok))
            ->get()
            ->sortBy(fn ($l) => $l->anggota->nama_anggota);
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'id_lahan' => ['required', 'exists:lahan_sawit,id_lahan'],
            'tanggal_panen' => ['required', 'date', 'before_or_equal:today'],
            'jumlah_tbs_kg' => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        // Pastikan lahan yang dipilih milik kelompok sendiri
        $this->pastikanMilik(LahanSawit::with('anggota')->find($data['id_lahan'])->anggota->id_kelompok);

        return $data;
    }
}

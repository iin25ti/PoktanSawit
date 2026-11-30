<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Desa;
use App\Models\JenisBibit;
use App\Models\Kecamatan;
use App\Models\LogAktivitas;
use App\Models\StatusLegalitas;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * A-06 Kelola Data Master: kecamatan, desa, jenis bibit, status legalitas.
 * Satu controller generik; konfigurasi tiap jenis ada di method konfigurasi().
 */
class MasterDataController extends Controller
{
    private function konfigurasi(string $jenis): array
    {
        return match ($jenis) {
            'kecamatan' => [
                'judul' => 'Kecamatan', 'model' => Kecamatan::class, 'tabel' => 'kecamatan', 'pk' => 'id_kecamatan',
                'kolom' => ['nama_kecamatan' => 'Nama Kecamatan', 'kabupaten' => 'Kabupaten'],
                'aturan' => fn ($id) => [
                    'nama_kecamatan' => ['required', 'string', 'max:100', Rule::unique('kecamatan')->ignore($id, 'id_kecamatan')],
                    'kabupaten' => ['nullable', 'string', 'max:100'],
                ],
            ],
            'desa' => [
                'judul' => 'Desa', 'model' => Desa::class, 'tabel' => 'desa', 'pk' => 'id_desa',
                'kolom' => ['nama_desa' => 'Nama Desa', 'id_kecamatan' => 'Kecamatan'],
                'aturan' => fn ($id) => [
                    'nama_desa' => ['required', 'string', 'max:100',
                        Rule::unique('desa', 'nama_desa')->where('id_kecamatan', request('id_kecamatan'))->ignore($id, 'id_desa')],
                    'id_kecamatan' => ['required', 'exists:kecamatan,id_kecamatan'],
                ],
            ],
            'bibit' => [
                'judul' => 'Jenis Bibit', 'model' => JenisBibit::class, 'tabel' => 'jenis_bibit', 'pk' => 'id_bibit',
                'kolom' => ['nama_bibit' => 'Nama Bibit', 'keterangan' => 'Keterangan'],
                'aturan' => fn ($id) => [
                    'nama_bibit' => ['required', 'string', 'max:100', Rule::unique('jenis_bibit')->ignore($id, 'id_bibit')],
                    'keterangan' => ['nullable', 'string', 'max:255'],
                ],
            ],
            'legalitas' => [
                'judul' => 'Status Legalitas Lahan', 'model' => StatusLegalitas::class, 'tabel' => 'status_legalitas', 'pk' => 'id_legalitas',
                'kolom' => ['nama_status' => 'Nama Status', 'keterangan' => 'Keterangan'],
                'aturan' => fn ($id) => [
                    'nama_status' => ['required', 'string', 'max:100', Rule::unique('status_legalitas')->ignore($id, 'id_legalitas')],
                    'keterangan' => ['nullable', 'string', 'max:255'],
                ],
            ],
        };
    }

    public function index(Request $request, string $jenis)
    {
        $cfg = $this->konfigurasi($jenis);
        $kolomCari = array_key_first($cfg['kolom']);
        $data = $cfg['model']::query()
            ->when($jenis === 'desa', fn ($q) => $q->with('kecamatan'))
            ->when($request->q, fn ($q, $v) => $q->where($kolomCari, 'like', "%{$v}%"))
            ->orderBy($kolomCari)
            ->paginate(10)->withQueryString();

        return view('admin.master.index', [
            'jenis' => $jenis, 'cfg' => $cfg, 'data' => $data, 'item' => null,
            'daftarKecamatan' => Kecamatan::orderBy('nama_kecamatan')->get(),
        ]);
    }

    public function store(Request $request, string $jenis)
    {
        $cfg = $this->konfigurasi($jenis);
        $item = $cfg['model']::create($request->validate(($cfg['aturan'])(null)));
        LogAktivitas::catat('Menambah data master '.$cfg['judul'].' "'.$item->{array_key_first($cfg['kolom'])}.'"');

        return back()->with('success', $cfg['judul'].' berhasil ditambahkan.');
    }

    public function edit(string $jenis, int $id)
    {
        $cfg = $this->konfigurasi($jenis);
        $item = $cfg['model']::findOrFail($id);
        $data = $cfg['model']::query()
            ->when($jenis === 'desa', fn ($q) => $q->with('kecamatan'))
            ->orderBy(array_key_first($cfg['kolom']))->paginate(10);

        return view('admin.master.index', [
            'jenis' => $jenis, 'cfg' => $cfg, 'data' => $data, 'item' => $item,
            'daftarKecamatan' => Kecamatan::orderBy('nama_kecamatan')->get(),
        ]);
    }

    public function update(Request $request, string $jenis, int $id)
    {
        $cfg = $this->konfigurasi($jenis);
        $item = $cfg['model']::findOrFail($id);
        $item->update($request->validate(($cfg['aturan'])($id)));
        LogAktivitas::catat('Mengubah data master '.$cfg['judul'].' #'.$id);

        return redirect()->route('admin.master.index', $jenis)->with('success', $cfg['judul'].' berhasil diperbarui.');
    }

    public function destroy(string $jenis, int $id)
    {
        $cfg = $this->konfigurasi($jenis);
        $item = $cfg['model']::findOrFail($id);

        try {
            $item->delete();
        } catch (QueryException) {
            return back()->with('error', $cfg['judul'].' tidak dapat dihapus karena masih digunakan oleh data lain.');
        }
        LogAktivitas::catat('Menghapus data master '.$cfg['judul'].' #'.$id);

        return back()->with('success', $cfg['judul'].' berhasil dihapus.');
    }
}

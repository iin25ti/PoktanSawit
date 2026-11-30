<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisBibit;
use App\Models\KelompokTani;
use App\Models\Kecamatan;
use App\Models\StatusLegalitas;
use App\Services\DataQuery;
use Illuminate\Http\Request;

/**
 * A-05 Monitoring Data seluruh wilayah.
 */
class MonitoringController extends Controller
{
    public function kelompok(Request $request)
    {
        $filter = $request->only('q', 'status', 'id_kecamatan');
        $kelompok = DataQuery::kelompok($filter)->withSum('lahan', 'luas_hektar')->paginate(10)->withQueryString();

        return view('admin.monitoring.kelompok', array_merge($this->referensi(), compact('kelompok', 'filter')));
    }

    public function detailKelompok(KelompokTani $kelompok)
    {
        $kelompok->load(['desa.kecamatan', 'user']);
        $ringkasan = DataQuery::ringkasan($kelompok->id_kelompok);
        $anggota = DataQuery::anggota([], $kelompok->id_kelompok)->paginate(10);

        return view('admin.monitoring.kelompok-show', compact('kelompok', 'ringkasan', 'anggota'));
    }

    public function anggota(Request $request)
    {
        $filter = $request->only('q', 'id_kecamatan', 'id_kelompok', 'jabatan');
        $anggota = DataQuery::anggota($filter)->paginate(15)->withQueryString();

        return view('admin.monitoring.anggota', array_merge($this->referensi(), compact('anggota', 'filter')));
    }

    public function lahan(Request $request)
    {
        $filter = $request->only('q', 'id_kecamatan', 'id_kelompok', 'id_bibit', 'id_legalitas');
        $query = DataQuery::lahan($filter);
        $totalLuas = (clone $query)->reorder()->sum('luas_hektar');
        $lahan = $query->paginate(15)->withQueryString();

        return view('admin.monitoring.lahan', array_merge($this->referensi(), compact('lahan', 'filter', 'totalLuas')));
    }

    public function panen(Request $request)
    {
        $filter = $request->only('q', 'id_kecamatan', 'id_kelompok', 'dari', 'sampai');
        $query = DataQuery::panen($filter);
        $total = (clone $query)->reorder()->sum('jumlah_tbs_kg');
        $panen = $query->paginate(15)->withQueryString();

        return view('admin.monitoring.panen', array_merge($this->referensi(), compact('panen', 'filter', 'total')));
    }

    private function referensi(): array
    {
        return [
            'daftarKecamatan' => Kecamatan::orderBy('nama_kecamatan')->get(),
            'daftarKelompok' => KelompokTani::disetujui()->orderBy('nama_kelompok')->get(),
            'daftarBibit' => JenisBibit::orderBy('nama_bibit')->get(),
            'daftarLegalitas' => StatusLegalitas::orderBy('nama_status')->get(),
        ];
    }
}

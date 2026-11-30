<?php

namespace App\Http\Controllers\Pengguna;

use App\Services\DataQuery;

/**
 * U-02 Dashboard Ringkasan kelompok.
 */
class DashboardController extends BasePenggunaController
{
    public function index()
    {
        $kelompok = $this->kelompok()->load('desa.kecamatan');
        $ringkasan = DataQuery::ringkasan($kelompok->id_kelompok);
        $grafik = DataQuery::panenBulanan($kelompok->id_kelompok);
        $panenTerbaru = DataQuery::panen([], $kelompok->id_kelompok)->limit(5)->get();

        return view('pengguna.dashboard', compact('kelompok', 'ringkasan', 'grafik', 'panenTerbaru'));
    }
}

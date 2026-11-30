<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KelompokTani;
use App\Services\DataQuery;

/**
 * A-02 Dashboard Statistik.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $ringkasan = DataQuery::ringkasan();
        $jumlahKelompok = KelompokTani::disetujui()->count();
        $menunggu = KelompokTani::with('desa.kecamatan')->where('status_verifikasi', 'menunggu')->latest()->get();
        $rekap = DataQuery::rekapWilayah();
        $panenBulanan = DataQuery::panenBulanan();

        return view('admin.dashboard', compact('ringkasan', 'jumlahKelompok', 'menunggu', 'rekap', 'panenBulanan'));
    }
}

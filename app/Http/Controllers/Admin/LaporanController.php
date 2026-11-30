<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\MengeksporLaporan;
use App\Http\Controllers\Controller;
use App\Models\KelompokTani;
use App\Models\Kecamatan;
use App\Models\LogAktivitas;
use App\Services\DataQuery;
use Illuminate\Http\Request;

/**
 * A-07 Laporan rekapitulasi per wilayah dan ekspor PDF/Excel.
 */
class LaporanController extends Controller
{
    use MengeksporLaporan;

    public function index(Request $request)
    {
        $filter = $request->only('dari', 'sampai', 'id_kecamatan', 'id_kelompok');
        $rekap = DataQuery::rekapWilayah($filter['dari'] ?? null, $filter['sampai'] ?? null);

        return view('admin.laporan', [
            'filter' => $filter,
            'rekap' => $rekap,
            'daftarKecamatan' => Kecamatan::orderBy('nama_kecamatan')->get(),
            'daftarKelompok' => KelompokTani::disetujui()->orderBy('nama_kelompok')->get(),
        ]);
    }

    public function export(Request $request, string $jenis, string $format)
    {
        $filter = $request->only('dari', 'sampai', 'id_kecamatan', 'id_kelompok');
        $judul = [
            'rekap' => 'Rekapitulasi Data per Wilayah',
            'kelompok' => 'Data Kelompok Tani',
            'anggota' => 'Data Anggota Petani',
            'lahan' => 'Data Lahan Sawit',
            'panen' => 'Data Hasil Panen',
        ][$jenis];

        $rows = match ($jenis) {
            'rekap' => DataQuery::rekapWilayah($filter['dari'] ?? null, $filter['sampai'] ?? null),
            'kelompok' => DataQuery::kelompok(['status' => 'disetujui', 'id_kecamatan' => $filter['id_kecamatan'] ?? null])
                ->withSum('lahan', 'luas_hektar')->get(),
            'anggota' => DataQuery::anggota($filter)->whereHas('kelompok', fn ($k) => $k->disetujui())->get(),
            'lahan' => DataQuery::lahan($filter)->whereHas('anggota.kelompok', fn ($k) => $k->disetujui())->get(),
            'panen' => DataQuery::panen($filter)->whereHas('lahan.anggota.kelompok', fn ($k) => $k->disetujui())->get(),
        };

        $keterangan = [];
        if (! empty($filter['id_kecamatan']) && $jenis !== 'rekap') {
            $keterangan[] = 'Kecamatan: '.Kecamatan::find($filter['id_kecamatan'])?->nama_kecamatan;
        }
        if (! empty($filter['id_kelompok']) && in_array($jenis, ['anggota', 'lahan', 'panen'])) {
            $keterangan[] = 'Kelompok: '.KelompokTani::find($filter['id_kelompok'])?->nama_kelompok;
        }
        if (in_array($jenis, ['rekap', 'panen']) && (! empty($filter['dari']) || ! empty($filter['sampai']))) {
            $keterangan[] = 'Periode panen: '.($filter['dari'] ?? 'awal').' s.d. '.($filter['sampai'] ?? 'sekarang');
        }

        LogAktivitas::catat('Mengekspor laporan '.$judul.' ('.strtoupper($format).')');

        return $this->unduhLaporan($jenis, $format, 'Laporan '.$judul, ['rows' => $rows, 'tampilKelompok' => true],
            $keterangan ? implode(' | ', $keterangan) : 'Seluruh wilayah');
    }
}

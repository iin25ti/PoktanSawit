<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Concerns\MengeksporLaporan;
use App\Models\LogAktivitas;
use App\Services\DataQuery;
use Illuminate\Http\Request;

/**
 * U-08 Cetak dan Ekspor Laporan (PDF / Excel).
 */
class LaporanController extends BasePenggunaController
{
    use MengeksporLaporan;

    public function index()
    {
        $kelompok = $this->kelompok();
        $ringkasan = DataQuery::ringkasan($kelompok->id_kelompok);

        return view('pengguna.laporan', compact('kelompok', 'ringkasan'));
    }

    public function export(Request $request, string $jenis, string $format)
    {
        $kelompok = $this->kelompok();
        $filter = $request->only('dari', 'sampai');
        $judulJenis = ['anggota' => 'Data Anggota', 'lahan' => 'Data Lahan Sawit', 'panen' => 'Data Hasil Panen'][$jenis];

        $rows = match ($jenis) {
            'anggota' => DataQuery::anggota([], $kelompok->id_kelompok)->get(),
            'lahan' => DataQuery::lahan([], $kelompok->id_kelompok)->get(),
            'panen' => DataQuery::panen($filter, $kelompok->id_kelompok)->get(),
        };

        $subjudul = $kelompok->nama_kelompok.' — '.$kelompok->wilayah;
        if ($jenis === 'panen' && ($filter['dari'] ?? $filter['sampai'] ?? null)) {
            $subjudul .= ' | Periode: '.($filter['dari'] ?? 'awal').' s.d. '.($filter['sampai'] ?? 'sekarang');
        }

        LogAktivitas::catat('Mengekspor laporan '.$judulJenis.' ('.strtoupper($format).')');

        return $this->unduhLaporan($jenis, $format, 'Laporan '.$judulJenis, ['rows' => $rows, 'tampilKelompok' => false], $subjudul);
    }
}

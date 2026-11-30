<?php

namespace App\Http\Controllers\Concerns;

use App\Exports\ViewExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Mengunduh laporan dalam format PDF (dompdf) atau Excel (Laravel Excel).
 * Tabel laporan berada di resources/views/laporan/tabel/{jenis}.blade.php
 */
trait MengeksporLaporan
{
    protected function unduhLaporan(string $jenis, string $format, string $judul, array $data, string $subjudul = '')
    {
        $payload = array_merge($data, [
            'jenis' => $jenis,
            'judul' => $judul,
            'subjudul' => $subjudul,
            'dicetak' => now()->translatedFormat('d F Y H:i'),
        ]);
        $namaFile = Str::slug($judul).'-'.now()->format('Ymd-His');

        if ($format === 'pdf') {
            return Pdf::loadView('laporan.pdf', $payload)
                ->setPaper('a4', 'landscape')
                ->download($namaFile.'.pdf');
        }

        return Excel::download(new ViewExport('laporan.excel', $payload), $namaFile.'.xlsx');
    }
}

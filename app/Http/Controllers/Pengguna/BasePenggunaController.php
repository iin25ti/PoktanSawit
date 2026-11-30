<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\KelompokTani;

/**
 * Dasar controller modul Pengguna: menyediakan kelompok tani milik akun yang login
 * dan memastikan pengurus hanya mengakses data kelompoknya sendiri.
 */
abstract class BasePenggunaController extends Controller
{
    protected function kelompok(): KelompokTani
    {
        $kelompok = auth()->user()->kelompokTani;
        abort_if(! $kelompok, 403, 'Akun ini belum terhubung dengan kelompok tani.');

        return $kelompok;
    }

    protected function pastikanMilik(?int $idKelompok): void
    {
        abort_if((int) $idKelompok !== (int) $this->kelompok()->id_kelompok, 404);
    }
}

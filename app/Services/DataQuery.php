<?php

namespace App\Services;

use App\Models\AnggotaTani;
use App\Models\HasilPanen;
use App\Models\KelompokTani;
use App\Models\Kecamatan;
use App\Models\LahanSawit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Query bersama untuk pencarian & filter (U-07), monitoring (A-05), dan laporan (U-08, A-07).
 * Jika $idKelompok diisi, data dibatasi pada kelompok tersebut (modul Pengguna).
 */
class DataQuery
{
    public static function kelompok(array $f = []): Builder
    {
        return KelompokTani::query()
            ->with(['desa.kecamatan', 'user'])
            ->withCount('anggota')
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('nama_kelompok', 'like', "%{$v}%")
                ->orWhere('nama_ketua', 'like', "%{$v}%")))
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status_verifikasi', $v))
            ->when($f['id_kecamatan'] ?? null, fn ($q, $v) => $q->whereHas('desa', fn ($d) => $d->where('id_kecamatan', $v)))
            ->orderBy('nama_kelompok');
    }

    public static function anggota(array $f = [], ?int $idKelompok = null): Builder
    {
        return AnggotaTani::query()
            ->with('kelompok.desa.kecamatan')
            ->withCount('lahan')
            ->withSum('lahan', 'luas_hektar')
            ->when($idKelompok, fn ($q, $v) => $q->where('id_kelompok', $v))
            ->when($f['id_kelompok'] ?? null, fn ($q, $v) => $q->where('id_kelompok', $v))
            ->when($f['id_kecamatan'] ?? null, fn ($q, $v) => $q->whereHas('kelompok.desa', fn ($d) => $d->where('id_kecamatan', $v)))
            ->when($f['jabatan'] ?? null, fn ($q, $v) => $q->where('jabatan', $v))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('nama_anggota', 'like', "%{$v}%")
                ->orWhere('nik', 'like', "%{$v}%")))
            ->orderBy('nama_anggota');
    }

    public static function lahan(array $f = [], ?int $idKelompok = null): Builder
    {
        return LahanSawit::query()
            ->with(['anggota.kelompok.desa.kecamatan', 'bibit', 'legalitas'])
            ->withSum('panen', 'jumlah_tbs_kg')
            ->when($idKelompok, fn ($q, $v) => $q->whereHas('anggota', fn ($a) => $a->where('id_kelompok', $v)))
            ->when($f['id_kelompok'] ?? null, fn ($q, $v) => $q->whereHas('anggota', fn ($a) => $a->where('id_kelompok', $v)))
            ->when($f['id_kecamatan'] ?? null, fn ($q, $v) => $q->whereHas('anggota.kelompok.desa', fn ($d) => $d->where('id_kecamatan', $v)))
            ->when($f['id_bibit'] ?? null, fn ($q, $v) => $q->where('id_bibit', $v))
            ->when($f['id_legalitas'] ?? null, fn ($q, $v) => $q->where('id_legalitas', $v))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('lokasi_lahan', 'like', "%{$v}%")
                ->orWhereHas('anggota', fn ($a) => $a->where('nama_anggota', 'like', "%{$v}%")->orWhere('nik', 'like', "%{$v}%"))))
            ->orderByDesc('id_lahan');
    }

    public static function panen(array $f = [], ?int $idKelompok = null): Builder
    {
        return HasilPanen::query()
            ->with('lahan.anggota.kelompok.desa.kecamatan')
            ->when($idKelompok, fn ($q, $v) => $q->whereHas('lahan.anggota', fn ($a) => $a->where('id_kelompok', $v)))
            ->when($f['id_kelompok'] ?? null, fn ($q, $v) => $q->whereHas('lahan.anggota', fn ($a) => $a->where('id_kelompok', $v)))
            ->when($f['id_kecamatan'] ?? null, fn ($q, $v) => $q->whereHas('lahan.anggota.kelompok.desa', fn ($d) => $d->where('id_kecamatan', $v)))
            ->when($f['id_lahan'] ?? null, fn ($q, $v) => $q->where('id_lahan', $v))
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal_panen', '>=', $v))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal_panen', '<=', $v))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->whereHas('lahan.anggota', fn ($a) => $a
                ->where('nama_anggota', 'like', "%{$v}%")->orWhere('nik', 'like', "%{$v}%")))
            ->orderByDesc('tanggal_panen')
            ->orderByDesc('id_panen');
    }

    /**
     * Rekapitulasi per kecamatan (A-07): jumlah kelompok, anggota, luas lahan, dan hasil panen.
     */
    public static function rekapWilayah(?string $dari = null, ?string $sampai = null): Collection
    {
        return Kecamatan::orderBy('nama_kecamatan')->get()->map(function ($kec) use ($dari, $sampai) {
            $idKelompok = KelompokTani::disetujui()
                ->whereHas('desa', fn ($d) => $d->where('id_kecamatan', $kec->id_kecamatan))
                ->pluck('id_kelompok');

            $idAnggota = AnggotaTani::whereIn('id_kelompok', $idKelompok)->pluck('id_anggota');
            $idLahan = LahanSawit::whereIn('id_anggota', $idAnggota)->pluck('id_lahan');

            $panen = HasilPanen::whereIn('id_lahan', $idLahan)
                ->when($dari, fn ($q) => $q->whereDate('tanggal_panen', '>=', $dari))
                ->when($sampai, fn ($q) => $q->whereDate('tanggal_panen', '<=', $sampai))
                ->sum('jumlah_tbs_kg');

            return (object) [
                'kecamatan' => $kec->nama_kecamatan,
                'kabupaten' => $kec->kabupaten,
                'jumlah_kelompok' => $idKelompok->count(),
                'jumlah_anggota' => $idAnggota->count(),
                'jumlah_lahan' => $idLahan->count(),
                'luas_lahan' => (float) LahanSawit::whereIn('id_lahan', $idLahan)->sum('luas_hektar'),
                'total_panen' => (float) $panen,
            ];
        });
    }

    /** Ringkasan angka untuk dashboard; $idKelompok null = seluruh kelompok disetujui. */
    public static function ringkasan(?int $idKelompok = null): array
    {
        $anggota = AnggotaTani::query()
            ->when($idKelompok, fn ($q, $v) => $q->where('id_kelompok', $v))
            ->when(! $idKelompok, fn ($q) => $q->whereHas('kelompok', fn ($k) => $k->disetujui()));
        $idAnggota = (clone $anggota)->pluck('id_anggota');
        $lahan = LahanSawit::whereIn('id_anggota', $idAnggota);
        $idLahan = (clone $lahan)->pluck('id_lahan');

        return [
            'anggota' => $idAnggota->count(),
            'lahan' => $idLahan->count(),
            'luas' => (float) (clone $lahan)->sum('luas_hektar'),
            'panen_total' => (float) HasilPanen::whereIn('id_lahan', $idLahan)->sum('jumlah_tbs_kg'),
            'panen_bulan_ini' => (float) HasilPanen::whereIn('id_lahan', $idLahan)
                ->whereBetween('tanggal_panen', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
                ->sum('jumlah_tbs_kg'),
        ];
    }

    /** Total panen per bulan (6 bulan terakhir) untuk grafik dashboard. */
    public static function panenBulanan(?int $idKelompok = null, int $bulan = 6): array
    {
        $hasil = [];
        for ($i = $bulan - 1; $i >= 0; $i--) {
            $awal = now()->startOfMonth()->subMonths($i);
            $total = HasilPanen::query()
                ->whereBetween('tanggal_panen', [$awal->toDateString(), $awal->copy()->endOfMonth()->toDateString()])
                ->when($idKelompok, fn ($q, $v) => $q->whereHas('lahan.anggota', fn ($a) => $a->where('id_kelompok', $v)))
                ->when(! $idKelompok, fn ($q) => $q->whereHas('lahan.anggota.kelompok', fn ($k) => $k->disetujui()))
                ->sum('jumlah_tbs_kg');
            $hasil[$awal->translatedFormat('M Y')] = round((float) $total / 1000, 2); // dalam ton
        }

        return $hasil;
    }
}

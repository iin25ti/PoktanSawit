<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * A-09 Cadangan Data: membuat, mengunduh, memulihkan, dan menghapus file backup (.sql).
 * Backup dibuat dengan PHP (tanpa mysqldump) sehingga berjalan di XAMPP/Laragon tanpa konfigurasi tambahan.
 * File disimpan di storage/app/private/backups.
 */
class BackupController extends Controller
{
    private const FOLDER = 'backups';
    private const HEADER = '-- PoktanSawit backup';
    private const POLA_NAMA = '/^poktansawit-backup-[0-9_-]+\.sql$/';

    /** Urutan tabel: induk lebih dulu agar relasi tetap konsisten. */
    private const TABEL = [
        'users', 'kecamatan', 'desa', 'jenis_bibit', 'status_legalitas',
        'kelompok_tani', 'anggota_tani', 'lahan_sawit', 'hasil_panen', 'log_aktivitas',
    ];

    public function index()
    {
        $disk = Storage::disk('local');
        $files = collect($disk->files(self::FOLDER))
            ->filter(fn ($f) => preg_match(self::POLA_NAMA, basename($f)))
            ->map(fn ($f) => (object) [
                'nama' => basename($f),
                'ukuran' => $disk->size($f),
                'waktu' => \Carbon\Carbon::createFromTimestamp($disk->lastModified($f))->setTimezone(config('app.timezone')),
            ])
            ->sortByDesc('waktu')->values();

        return view('admin.backup', compact('files'));
    }

    public function store()
    {
        $pdo = DB::getPdo();
        $grammar = DB::getQueryGrammar();
        $sql = self::HEADER.' | dibuat '.now()->format('Y-m-d H:i:s').' | driver '.DB::getDriverName()."\n\n";

        foreach (self::TABEL as $tabel) {
            $sql .= "-- Tabel {$tabel}\nDELETE FROM ".$grammar->wrapTable($tabel).";\n";
            $baris = DB::table($tabel)->get();

            foreach ($baris->chunk(200) as $potongan) {
                $kolom = array_keys((array) $potongan->first());
                $nilai = $potongan->map(fn ($r) => '('.collect((array) $r)
                    ->map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v))
                    ->implode(', ').')')->implode(",\n");

                $sql .= 'INSERT INTO '.$grammar->wrapTable($tabel).' ('
                    .collect($kolom)->map(fn ($k) => $grammar->wrap($k))->implode(', ')
                    .") VALUES\n{$nilai};\n";
            }
            $sql .= "\n";
        }

        $nama = 'poktansawit-backup-'.now()->format('Y-m-d_His').'.sql';
        Storage::disk('local')->put(self::FOLDER.'/'.$nama, $sql);
        LogAktivitas::catat('Membuat cadangan data '.$nama);

        return back()->with('success', 'Cadangan data berhasil dibuat: '.$nama);
    }

    public function download(string $file)
    {
        $path = $this->path($file);
        LogAktivitas::catat('Mengunduh cadangan data '.$file);

        return Storage::disk('local')->download($path);
    }

    public function restore(Request $request)
    {
        $request->validate([
            'nama_file' => ['nullable', 'string'],
            'file_sql' => ['nullable', 'required_without:nama_file', 'file', 'max:51200'],
        ]);

        if ($request->hasFile('file_sql')) {
            if (strtolower($request->file('file_sql')->getClientOriginalExtension()) !== 'sql') {
                return back()->with('error', 'File harus berekstensi .sql');
            }
            $sql = file_get_contents($request->file('file_sql')->getRealPath());
            $sumber = $request->file('file_sql')->getClientOriginalName();
        } else {
            $sql = Storage::disk('local')->get($this->path($request->nama_file));
            $sumber = $request->nama_file;
        }

        if (! str_starts_with((string) $sql, self::HEADER)) {
            return back()->with('error', 'File bukan cadangan PoktanSawit yang valid.');
        }

        try {
            Schema::disableForeignKeyConstraints();
            DB::unprepared($sql);
        } catch (Throwable $e) {
            return back()->with('error', 'Pemulihan gagal: '.$e->getMessage());
        } finally {
            Schema::enableForeignKeyConstraints();
        }

        rescue(fn () => LogAktivitas::catat('Memulihkan data dari cadangan '.$sumber), report: false);

        return back()->with('success', 'Data berhasil dipulihkan dari '.$sumber.'.');
    }

    public function destroy(string $file)
    {
        Storage::disk('local')->delete($this->path($file));
        LogAktivitas::catat('Menghapus cadangan data '.$file);

        return back()->with('success', 'File cadangan dihapus.');
    }

    /** Validasi nama file untuk mencegah akses di luar folder backup. */
    private function path(?string $file): string
    {
        abort_unless($file && preg_match(self::POLA_NAMA, $file) && Storage::disk('local')->exists(self::FOLDER.'/'.$file), 404);

        return self::FOLDER.'/'.$file;
    }
}

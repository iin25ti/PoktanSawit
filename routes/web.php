<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pengguna;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

/*
|--------------------------------------------------------------------------
| Autentikasi (U-01 Registrasi & Login, A-01 Login Admin)
| Satu halaman login untuk semua peran; setelah masuk diarahkan sesuai peran.
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
    // Login sudah satu pintu; alamat lama /admin/login diarahkan ke /login
    Route::redirect('/admin/login', '/login');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'aktif'])->group(function () {
    // Arahkan ke dashboard sesuai peran
    Route::get('/dashboard', function () {
        return auth()->user()->isSuperAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pengguna.dashboard');
    })->name('dashboard');

    // U-09 Kelola Akun (dipakai kedua peran)
    Route::get('/akun', [AkunController::class, 'edit'])->name('akun.edit');
    Route::put('/akun', [AkunController::class, 'update'])->name('akun.update');
    Route::put('/akun/password', [AkunController::class, 'updatePassword'])->name('akun.password');

    /*
    |----------------------------------------------------------------------
    | Modul Pengguna (pengurus kelompok tani)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:pengguna')->prefix('pengguna')->name('pengguna.')->group(function () {
        Route::get('/dashboard', [Pengguna\DashboardController::class, 'index'])->name('dashboard');           // U-02
        Route::get('/profil', [Pengguna\ProfilKelompokController::class, 'edit'])->name('profil.edit');       // U-03
        Route::put('/profil', [Pengguna\ProfilKelompokController::class, 'update'])->name('profil.update');
        Route::resource('anggota', Pengguna\AnggotaController::class)->parameters(['anggota' => 'anggota']); // U-04
        Route::resource('lahan', Pengguna\LahanController::class);                                           // U-05
        Route::resource('panen', Pengguna\PanenController::class)->except('show');                           // U-06
        Route::get('/laporan', [Pengguna\LaporanController::class, 'index'])->name('laporan.index');         // U-08
        Route::get('/laporan/{jenis}/{format}', [Pengguna\LaporanController::class, 'export'])
            ->whereIn('jenis', ['anggota', 'lahan', 'panen'])
            ->whereIn('format', ['pdf', 'excel'])
            ->name('laporan.export');
    });

    /*
    |----------------------------------------------------------------------
    | Modul Super Admin
    |----------------------------------------------------------------------
    */
    Route::middleware('role:super_admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');            // A-02

        // A-03 Kelola Pengguna
        Route::resource('pengguna', Admin\PenggunaController::class)->except('show')->parameters(['pengguna' => 'user']);
        Route::patch('/pengguna/{user}/status', [Admin\PenggunaController::class, 'toggleStatus'])->name('pengguna.status');
        Route::patch('/pengguna/{user}/reset-password', [Admin\PenggunaController::class, 'resetPassword'])->name('pengguna.reset');

        // A-04 Verifikasi Kelompok Tani
        Route::get('/verifikasi', [Admin\VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::get('/verifikasi/{kelompok}', [Admin\VerifikasiController::class, 'show'])->name('verifikasi.show');
        Route::patch('/verifikasi/{kelompok}/setujui', [Admin\VerifikasiController::class, 'setujui'])->name('verifikasi.setujui');
        Route::patch('/verifikasi/{kelompok}/tolak', [Admin\VerifikasiController::class, 'tolak'])->name('verifikasi.tolak');

        // A-05 Monitoring Data
        Route::get('/monitoring/kelompok', [Admin\MonitoringController::class, 'kelompok'])->name('monitoring.kelompok');
        Route::get('/monitoring/kelompok/{kelompok}', [Admin\MonitoringController::class, 'detailKelompok'])->name('monitoring.kelompok.show');
        Route::get('/monitoring/anggota', [Admin\MonitoringController::class, 'anggota'])->name('monitoring.anggota');
        Route::get('/monitoring/lahan', [Admin\MonitoringController::class, 'lahan'])->name('monitoring.lahan');
        Route::get('/monitoring/panen', [Admin\MonitoringController::class, 'panen'])->name('monitoring.panen');

        // A-06 Kelola Data Master
        Route::prefix('master/{jenis}')->whereIn('jenis', ['kecamatan', 'desa', 'bibit', 'legalitas'])
            ->name('master.')->group(function () {
                Route::get('/', [Admin\MasterDataController::class, 'index'])->name('index');
                Route::post('/', [Admin\MasterDataController::class, 'store'])->name('store');
                Route::get('/{id}/edit', [Admin\MasterDataController::class, 'edit'])->whereNumber('id')->name('edit');
                Route::put('/{id}', [Admin\MasterDataController::class, 'update'])->whereNumber('id')->name('update');
                Route::delete('/{id}', [Admin\MasterDataController::class, 'destroy'])->whereNumber('id')->name('destroy');
            });

        // A-07 Laporan & Ekspor
        Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{jenis}/{format}', [Admin\LaporanController::class, 'export'])
            ->whereIn('jenis', ['rekap', 'kelompok', 'anggota', 'lahan', 'panen'])
            ->whereIn('format', ['pdf', 'excel'])
            ->name('laporan.export');

        // A-08 Log Aktivitas
        Route::get('/log', [Admin\LogAktivitasController::class, 'index'])->name('log.index');

        // A-09 Cadangan Data
        Route::get('/backup', [Admin\BackupController::class, 'index'])->name('backup.index');
        Route::post('/backup', [Admin\BackupController::class, 'store'])->name('backup.store');
        Route::get('/backup/{file}/unduh', [Admin\BackupController::class, 'download'])->name('backup.download');
        Route::post('/backup/pulihkan', [Admin\BackupController::class, 'restore'])->name('backup.restore');
        Route::delete('/backup/{file}', [Admin\BackupController::class, 'destroy'])->name('backup.destroy');
    });
});

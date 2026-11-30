# PoktanSawit

**Sistem Informasi Kelompok Tani Kelapa Sawit** berbasis web. Dibuat untuk Project UAS mata kuliah *Bengkel Pemrograman Framework*, Program Studi Teknik Informatika, Politeknik Caltex Riau.

Disusun oleh:
1. M. LC Alfarabie (2555301226)
2. Iin Febyyanti (2555301222)

Kelas 2 TI F, 2026/2027

---

## Teknologi

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 12 (PHP 8.2+) |
| Basis data | MySQL / MariaDB |
| Template UI | [AdminLTE 4](https://github.com/ColorlibHQ/AdminLTE) (Bootstrap 5.3, lisensi MIT) |
| Ikon & grafik | Bootstrap Icons, Chart.js |
| Ekspor PDF | barryvdh/laravel-dompdf |
| Ekspor Excel | maatwebsite/excel |

## Fitur

### Modul Pengguna (pengurus kelompok tani)
| Kode | Fitur |
|---|---|
| U-01 | Registrasi akun dan data awal kelompok, lalu login (akun aktif setelah diverifikasi Super Admin) |
| U-02 | Dashboard ringkasan: jumlah anggota, luas lahan, hasil panen, dan grafik panen 6 bulan |
| U-03 | Kelola profil kelompok tani |
| U-04 | CRUD data anggota petani (NIK, nama, alamat, jabatan, tanggal bergabung) |
| U-05 | CRUD data lahan sawit (luas, tahun tanam, bibit, legalitas, lokasi) |
| U-06 | Pencatatan hasil panen (tanggal dan jumlah TBS) |
| U-07 | Pencarian dan filter (kata kunci, jabatan, bibit, legalitas, periode), dengan pagination |
| U-08 | Cetak/ekspor laporan anggota, lahan, dan panen ke PDF dan Excel |
| U-09 | Kelola akun: ubah data diri dan kata sandi |

### Modul Super Admin
| Kode | Fitur |
|---|---|
| A-01 | Login khusus admin (`/admin/login`) |
| A-02 | Dashboard statistik dan grafik per kecamatan |
| A-03 | Kelola pengguna: aktif/nonaktif, atur peran, reset kata sandi |
| A-04 | Verifikasi kelompok tani: setujui atau tolak dengan alasan |
| A-05 | Monitoring seluruh data kelompok, anggota, lahan, dan panen |
| A-06 | Kelola data master: kecamatan, desa, jenis bibit, status legalitas |
| A-07 | Laporan rekapitulasi per wilayah dan ekspor PDF/Excel |
| A-08 | Log aktivitas pengguna (audit) |
| A-09 | Cadangan data (backup), unduh, dan pemulihan (restore) |

## Struktur Basis Data

Mengikuti ERD di proposal, ditambah tabel data master:

```
users (id_user) 1──1 kelompok_tani (id_kelompok) 1──N anggota_tani (id_anggota)
anggota_tani 1──N lahan_sawit (id_lahan) 1──N hasil_panen (id_panen)
users 1──N log_aktivitas (id_log)
Master: kecamatan 1──N desa ── kelompok_tani; jenis_bibit, status_legalitas ── lahan_sawit
```

## Cara Instalasi (XAMPP / Laragon)

Kebutuhan: PHP 8.2 ke atas, Composer, MySQL/MariaDB, serta ekstensi PHP `gd`, `zip`, `intl`, `mbstring`, dan `pdo_mysql`. Di XAMPP, aktifkan ekstensi `gd`, `zip`, dan `intl` di `php.ini` dengan menghapus tanda `;` di depannya.

```bash
# 1. Clone repo
git clone https://github.com/iin25ti/PoktanSawit.git
cd PoktanSawit

# 2. Install dependency PHP
composer install

# 3. Salin konfigurasi lalu buat app key
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# 4. Buat database "poktansawit" di phpMyAdmin, lalu sesuaikan DB_* di .env bila perlu

# 5. Migrasi dan isi data contoh
php artisan migrate --seed

# 6. Jalankan
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun Demo (dari seeder)

| Peran | Email | Kata sandi | Halaman login |
|---|---|---|---|
| Super Admin | admin@poktansawit.test | password | `/admin/login` |
| Pengguna (disetujui) | pengurus1@poktansawit.test s.d. pengurus6@poktansawit.test | password | `/login` |
| Pengguna (menunggu verifikasi) | pengurus7@ dan pengurus8@poktansawit.test | password | `/login` |
| Pengguna (ditolak) | pengurus9@poktansawit.test | password | `/login` |

Seeder membuat 5 kecamatan (Kampar, Siak, Pelalawan), 15 desa, 6 jenis bibit, 5 status legalitas, 9 kelompok tani, serta anggota, lahan, dan riwayat panen 6 bulan terakhir.

## Struktur Folder Penting

```
app/
├── Http/Controllers/
│   ├── AuthController.php           # U-01, A-01
│   ├── AkunController.php           # U-09
│   ├── Pengguna/                    # U-02 s.d. U-08
│   ├── Admin/                       # A-02 s.d. A-09
│   └── Concerns/MengeksporLaporan.php
├── Http/Middleware/                 # role & status akun
├── Models/                          # User, KelompokTani, AnggotaTani, LahanSawit, HasilPanen, LogAktivitas, data master
├── Services/DataQuery.php           # query pencarian/filter, rekap, ringkasan
└── Exports/ViewExport.php           # ekspor Excel
database/migrations, database/seeders
resources/views/
├── layouts/ (app = AdminLTE, auth = login/register)
├── pengguna/, admin/, laporan/
public/vendor/adminlte/              # aset AdminLTE 4
```

## Lisensi

Kode aplikasi dibuat untuk keperluan akademik. Template AdminLTE © ColorlibHQ, lisensi MIT (lihat `public/vendor/adminlte/LICENSE`).

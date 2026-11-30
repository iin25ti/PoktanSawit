<?php

namespace Database\Seeders;

use App\Models\AnggotaTani;
use App\Models\Desa;
use App\Models\HasilPanen;
use App\Models\JenisBibit;
use App\Models\KelompokTani;
use App\Models\LahanSawit;
use App\Models\LogAktivitas;
use App\Models\StatusLegalitas;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

/**
 * Data contoh agar dashboard, grafik, pagination, dan laporan langsung terisi.
 * Akun pengurus demo: pengurus1@poktansawit.test s.d. pengurus9@poktansawit.test (password: password)
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $desa = Desa::pluck('id_desa')->all();
        $bibit = JenisBibit::pluck('id_bibit')->all();
        $legalitas = StatusLegalitas::pluck('id_legalitas')->all();

        $namaKelompok = [
            'Tani Makmur', 'Sawit Jaya', 'Karya Bersama', 'Sido Rukun', 'Maju Bersama',
            'Harapan Baru', 'Sumber Rezeki', 'Berkah Tani', 'Mekar Sari',
        ];

        foreach ($namaKelompok as $i => $nama) {
            $no = $i + 1;
            // 6 kelompok disetujui, 2 menunggu verifikasi, 1 ditolak
            $status = $no <= 6 ? 'disetujui' : ($no <= 8 ? 'menunggu' : 'ditolak');

            $user = User::create([
                'nama_user' => $faker->name(),
                'email' => "pengurus{$no}@poktansawit.test",
                'password' => 'password',
                'role' => User::ROLE_PENGGUNA,
                'no_telepon' => '08'.$faker->numerify('##########'),
                'status_akun' => $status === 'disetujui' ? 'aktif' : 'menunggu',
            ]);

            $kelompok = KelompokTani::create([
                'id_user' => $user->id_user,
                'nama_kelompok' => 'Poktan '.$nama,
                'id_desa' => $faker->randomElement($desa),
                'alamat' => 'Jl. '.$faker->streetName().' No. '.$faker->buildingNumber(),
                'nama_ketua' => $user->nama_user,
                'tahun_berdiri' => $faker->numberBetween(2005, 2022),
                'kontak' => $user->no_telepon,
                'status_verifikasi' => $status,
                'alasan_penolakan' => $status === 'ditolak' ? 'Dokumen pendukung kelompok belum lengkap.' : null,
                'diverifikasi_pada' => $status === 'menunggu' ? null : now()->subDays(rand(30, 200)),
            ]);

            if ($status !== 'disetujui') {
                continue;
            }

            $jumlahAnggota = rand(8, 15);
            for ($a = 0; $a < $jumlahAnggota; $a++) {
                $anggota = AnggotaTani::create([
                    'id_kelompok' => $kelompok->id_kelompok,
                    'nik' => '14'.$faker->unique()->numerify('##############'),
                    'nama_anggota' => $a === 0 ? $user->nama_user : $faker->name(),
                    'alamat' => 'Dusun '.$faker->numberBetween(1, 5).', '.$faker->streetName(),
                    'jabatan' => match ($a) { 0 => 'Ketua', 1 => 'Sekretaris', 2 => 'Bendahara', default => 'Anggota' },
                    'no_telepon' => '08'.$faker->numerify('##########'),
                    'tgl_bergabung' => $faker->dateTimeBetween('-8 years', '-3 months'),
                ]);

                for ($l = 0; $l < rand(1, 2); $l++) {
                    $lahan = LahanSawit::create([
                        'id_anggota' => $anggota->id_anggota,
                        'luas_hektar' => $faker->randomFloat(2, 0.5, 4),
                        'tahun_tanam' => $faker->numberBetween(2000, 2020),
                        'id_bibit' => $faker->randomElement($bibit),
                        'id_legalitas' => $faker->randomElement($legalitas),
                        'lokasi_lahan' => 'Blok '.strtoupper($faker->randomLetter()).'-'.$faker->numberBetween(1, 20),
                    ]);

                    // Panen setiap ±2 minggu selama 6 bulan terakhir
                    $tanggal = now()->subMonths(6)->startOfWeek();
                    while ($tanggal->lt(now())) {
                        HasilPanen::create([
                            'id_lahan' => $lahan->id_lahan,
                            'tanggal_panen' => $tanggal->copy(),
                            'jumlah_tbs_kg' => round($lahan->luas_hektar * $faker->numberBetween(700, 1100), 2),
                            'catatan' => $faker->optional(0.2)->randomElement(['Buah agak mentah', 'Hujan, panen tertunda', 'Hasil bagus']),
                        ]);
                        $tanggal->addDays(14);
                    }
                }
            }
        }

        LogAktivitas::create([
            'id_user' => User::where('role', User::ROLE_SUPER_ADMIN)->value('id_user'),
            'aktivitas' => 'Inisialisasi data contoh (seeder)',
            'ip_address' => '127.0.0.1',
            'waktu' => now(),
        ]);
    }
}

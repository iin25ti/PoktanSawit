<?php

namespace Database\Seeders;

use App\Models\Desa;
use App\Models\JenisBibit;
use App\Models\Kecamatan;
use App\Models\StatusLegalitas;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $wilayah = [
            ['Tapung', 'Kampar', ['Kijang Rejo', 'Pantai Cermin', 'Sumber Makmur']],
            ['Tapung Hilir', 'Kampar', ['Kota Garo', 'Kijang Jaya', 'Tanah Tinggi']],
            ['Kandis', 'Siak', ['Belutu', 'Libo Jaya', 'Kandis Kota']],
            ['Minas', 'Siak', ['Minas Jaya', 'Mandi Angin', 'Rantau Bertuah']],
            ['Pangkalan Kerinci', 'Pelalawan', ['Kerinci Kanan', 'Makmur', 'Rantau Baru']],
        ];

        foreach ($wilayah as [$kecamatan, $kabupaten, $daftarDesa]) {
            $kec = Kecamatan::firstOrCreate(['nama_kecamatan' => $kecamatan], ['kabupaten' => $kabupaten]);
            foreach ($daftarDesa as $desa) {
                Desa::firstOrCreate(['id_kecamatan' => $kec->id_kecamatan, 'nama_desa' => $desa]);
            }
        }

        $bibit = [
            ['Tenera DxP PPKS', 'Bibit unggul Pusat Penelitian Kelapa Sawit'],
            ['DxP Simalungun', 'Varietas PPKS'],
            ['DxP Socfindo', 'Varietas PT Socfindo'],
            ['DxP Topaz', 'Varietas PT Tunggal Yunus Estate'],
            ['DxP Lonsum', 'Varietas PT PP London Sumatra'],
            ['Bibit Asalan', 'Bibit tidak bersertifikat'],
        ];
        foreach ($bibit as [$nama, $ket]) {
            JenisBibit::firstOrCreate(['nama_bibit' => $nama], ['keterangan' => $ket]);
        }

        $legalitas = [
            ['SHM', 'Sertifikat Hak Milik'],
            ['SKT', 'Surat Keterangan Tanah'],
            ['SKGR', 'Surat Keterangan Ganti Rugi'],
            ['STDB', 'Surat Tanda Daftar Budidaya'],
            ['Belum Ada', 'Belum memiliki dokumen legalitas'],
        ];
        foreach ($legalitas as [$nama, $ket]) {
            StatusLegalitas::firstOrCreate(['nama_status' => $nama], ['keterangan' => $ket]);
        }
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu kelompok tani memiliki banyak anggota (1:N)
        Schema::create('anggota_tani', function (Blueprint $table) {
            $table->id('id_anggota');
            $table->foreignId('id_kelompok')->constrained('kelompok_tani', 'id_kelompok')->cascadeOnDelete();
            $table->string('nik', 16)->unique();
            $table->string('nama_anggota', 100);
            $table->string('alamat')->nullable();
            $table->string('jabatan', 50)->default('Anggota');
            $table->string('no_telepon', 20)->nullable();
            $table->date('tgl_bergabung')->nullable();
            $table->timestamps();
        });

        // Satu anggota memiliki satu atau lebih lahan (1:N)
        Schema::create('lahan_sawit', function (Blueprint $table) {
            $table->id('id_lahan');
            $table->foreignId('id_anggota')->constrained('anggota_tani', 'id_anggota')->cascadeOnDelete();
            $table->decimal('luas_hektar', 8, 2);
            $table->year('tahun_tanam')->nullable();
            $table->foreignId('id_bibit')->nullable()->constrained('jenis_bibit', 'id_bibit')->nullOnDelete();
            $table->foreignId('id_legalitas')->nullable()->constrained('status_legalitas', 'id_legalitas')->nullOnDelete();
            $table->string('lokasi_lahan')->nullable();
            $table->timestamps();
        });

        // Setiap lahan memiliki banyak catatan hasil panen (1:N)
        Schema::create('hasil_panen', function (Blueprint $table) {
            $table->id('id_panen');
            $table->foreignId('id_lahan')->constrained('lahan_sawit', 'id_lahan')->cascadeOnDelete();
            $table->date('tanggal_panen');
            $table->decimal('jumlah_tbs_kg', 10, 2);
            $table->string('catatan')->nullable();
            $table->timestamps();
        });

        // Log aktivitas pengguna (A-08)
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('id_user')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->string('aktivitas');
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('waktu')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
        Schema::dropIfExists('hasil_panen');
        Schema::dropIfExists('lahan_sawit');
        Schema::dropIfExists('anggota_tani');
    }
};

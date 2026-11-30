<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelompok_tani', function (Blueprint $table) {
            $table->id('id_kelompok');
            // Relasi 1:1 dengan users (satu akun pengurus = satu kelompok tani)
            $table->foreignId('id_user')->unique()->constrained('users', 'id_user')->cascadeOnDelete();
            $table->string('nama_kelompok', 150);
            $table->foreignId('id_desa')->nullable()->constrained('desa', 'id_desa')->nullOnDelete();
            $table->string('alamat')->nullable();
            $table->string('nama_ketua', 100);
            $table->year('tahun_berdiri')->nullable();
            $table->string('kontak', 20)->nullable();
            $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelompok_tani');
    }
};

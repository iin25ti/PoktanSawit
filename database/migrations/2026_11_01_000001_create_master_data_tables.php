<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel data master (A-06): kecamatan, desa, jenis bibit, dan status legalitas lahan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kecamatan', function (Blueprint $table) {
            $table->id('id_kecamatan');
            $table->string('nama_kecamatan', 100)->unique();
            $table->string('kabupaten', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('desa', function (Blueprint $table) {
            $table->id('id_desa');
            $table->foreignId('id_kecamatan')->constrained('kecamatan', 'id_kecamatan')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_desa', 100);
            $table->timestamps();
            $table->unique(['id_kecamatan', 'nama_desa']);
        });

        Schema::create('jenis_bibit', function (Blueprint $table) {
            $table->id('id_bibit');
            $table->string('nama_bibit', 100)->unique();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('status_legalitas', function (Blueprint $table) {
            $table->id('id_legalitas');
            $table->string('nama_status', 100)->unique();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_legalitas');
        Schema::dropIfExists('jenis_bibit');
        Schema::dropIfExists('desa');
        Schema::dropIfExists('kecamatan');
    }
};

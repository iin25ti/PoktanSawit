<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class KelompokTani extends Model
{
    protected $table = 'kelompok_tani';
    protected $primaryKey = 'id_kelompok';

    protected $fillable = [
        'id_user', 'nama_kelompok', 'id_desa', 'alamat', 'nama_ketua',
        'tahun_berdiri', 'kontak', 'status_verifikasi', 'alasan_penolakan', 'diverifikasi_pada',
    ];

    protected function casts(): array
    {
        return ['diverifikasi_pada' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class, 'id_desa', 'id_desa');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaTani::class, 'id_kelompok', 'id_kelompok');
    }

    public function lahan(): HasManyThrough
    {
        return $this->hasManyThrough(LahanSawit::class, AnggotaTani::class, 'id_kelompok', 'id_anggota', 'id_kelompok', 'id_anggota');
    }

    /** Teks "Desa X, Kec. Y" untuk tampilan. */
    public function getWilayahAttribute(): string
    {
        if (! $this->desa) {
            return '-';
        }

        return 'Desa '.$this->desa->nama_desa.', Kec. '.($this->desa->kecamatan->nama_kecamatan ?? '-');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status_verifikasi', 'disetujui');
    }
}

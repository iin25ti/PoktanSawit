<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnggotaTani extends Model
{
    protected $table = 'anggota_tani';
    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'id_kelompok', 'nik', 'nama_anggota', 'alamat', 'jabatan', 'no_telepon', 'tgl_bergabung',
    ];

    protected function casts(): array
    {
        return ['tgl_bergabung' => 'date'];
    }

    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(KelompokTani::class, 'id_kelompok', 'id_kelompok');
    }

    public function lahan(): HasMany
    {
        return $this->hasMany(LahanSawit::class, 'id_anggota', 'id_anggota');
    }
}

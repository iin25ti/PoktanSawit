<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LahanSawit extends Model
{
    protected $table = 'lahan_sawit';
    protected $primaryKey = 'id_lahan';

    protected $fillable = [
        'id_anggota', 'luas_hektar', 'tahun_tanam', 'id_bibit', 'id_legalitas', 'lokasi_lahan',
    ];

    protected function casts(): array
    {
        return ['luas_hektar' => 'decimal:2'];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(AnggotaTani::class, 'id_anggota', 'id_anggota');
    }

    public function bibit(): BelongsTo
    {
        return $this->belongsTo(JenisBibit::class, 'id_bibit', 'id_bibit');
    }

    public function legalitas(): BelongsTo
    {
        return $this->belongsTo(StatusLegalitas::class, 'id_legalitas', 'id_legalitas');
    }

    public function panen(): HasMany
    {
        return $this->hasMany(HasilPanen::class, 'id_lahan', 'id_lahan');
    }

    /** Label singkat lahan untuk dropdown, contoh: "Budi - 2,00 Ha (Blok A)". */
    public function getLabelAttribute(): string
    {
        return ($this->anggota->nama_anggota ?? '-').' - '.number_format((float) $this->luas_hektar, 2, ',', '.').' Ha'
            .($this->lokasi_lahan ? ' ('.$this->lokasi_lahan.')' : '');
    }
}

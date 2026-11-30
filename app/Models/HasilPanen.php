<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilPanen extends Model
{
    protected $table = 'hasil_panen';
    protected $primaryKey = 'id_panen';

    protected $fillable = ['id_lahan', 'tanggal_panen', 'jumlah_tbs_kg', 'catatan'];

    protected function casts(): array
    {
        return [
            'tanggal_panen' => 'date',
            'jumlah_tbs_kg' => 'decimal:2',
        ];
    }

    public function lahan(): BelongsTo
    {
        return $this->belongsTo(LahanSawit::class, 'id_lahan', 'id_lahan');
    }
}

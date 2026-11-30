<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log';
    public $timestamps = false;

    protected $fillable = ['id_user', 'aktivitas', 'ip_address', 'waktu'];

    protected function casts(): array
    {
        return ['waktu' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /** Catat aktivitas pengguna yang sedang login (dipakai di seluruh controller). */
    public static function catat(string $aktivitas, ?int $idUser = null): void
    {
        static::create([
            'id_user' => $idUser ?? auth()->id(),
            'aktivitas' => $aktivitas,
            'ip_address' => request()->ip(),
            'waktu' => now(),
        ]);
    }
}

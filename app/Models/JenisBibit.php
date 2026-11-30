<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisBibit extends Model
{
    protected $table = 'jenis_bibit';
    protected $primaryKey = 'id_bibit';
    protected $fillable = ['nama_bibit', 'keterangan'];
}

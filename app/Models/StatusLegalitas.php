<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusLegalitas extends Model
{
    protected $table = 'status_legalitas';
    protected $primaryKey = 'id_legalitas';
    protected $fillable = ['nama_status', 'keterangan'];
}

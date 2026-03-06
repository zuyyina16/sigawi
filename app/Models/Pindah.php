<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pindah extends Model
{
    Protected $table = 'penduduk_pindah';
    Protected $primaryKey = 'id_pindah';
    Protected $guarded = [];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kematian extends Model
{
        protected $table = 'kematian';
    protected $primaryKey = 'id_kematian';
    protected $guarded = [];

    public function penduduk(){
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }
}

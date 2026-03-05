<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehilangan extends Model
{
    protected $table = 'kehilangan';
    protected $primaryKey = 'id_kehilangan';
    protected $guarded = [];

    public function penduduk(){
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }
}

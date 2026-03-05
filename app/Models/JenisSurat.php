<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    protected $table = 'jenis_surat';
    protected $primaryKey = 'id_jenis';
    protected $fillable =[
        'nama_surat',
    ];

    public function Surat(){
        return $this->hasMany(Surat::class, 'id_jenis_surat', 'id_jenis');
    }
}

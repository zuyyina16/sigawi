<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumen';
    protected $primaryKey = 'id_dokumen';
    protected $fillable = [
        'id_penduduk',
        'id_jenis_dokumen',
        'nomor',
        'file',
    ];
    public $timestamps = false;

    public function penduduk(){
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }

    public function jenisdokumen(){
        return $this->belongsTo(JenisDokumen::class, 'id_jenis_dokumen', 'id_jenis');
    }   
}

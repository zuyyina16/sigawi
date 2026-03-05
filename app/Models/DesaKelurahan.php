<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kecamatan;

class DesaKelurahan extends Model
{
    protected $primaryKey = 'id_desa_kelurahan';
    protected $table = 'desa_kelurahan';
    protected $fillable = [
        'nama', 
        'tipe',
        'id_kecamatan'
    ];

    public function kecamatan(){
        return $this->belongsTo(Kecamatan::class,'id_kecamatan', 'id_kecamatan');
    }

}

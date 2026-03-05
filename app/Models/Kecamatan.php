<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DesaKelurahan;

class Kecamatan extends Model
{
     protected $primaryKey = 'id_kecamatan';
    protected $table = 'kecamatan'; 
    protected $fillable = [
        'nama_kecamatan',
        'id_kabupaten',
    ];
    
    public function desaKelurahan(){
        return $this->hasMany(DesaKelurahan::class,'id_kecamatan', 'id_kecamatan');
    }
    public function kabupaten(){
        return $this->belongsTo(Kabupaten::class, 'id_kabupaten', 'id_kabupaten');
    }
}

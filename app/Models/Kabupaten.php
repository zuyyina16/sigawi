<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Provinsi;
use App\Models\Kecamatan;

class Kabupaten extends Model
{
    protected $table = 'kabupaten_kota';
    protected $fillable = [
        'nama_kabupaten',
        'id_provinsi',
    ];
    protected $primaryKey = 'id_kabupaten';
    public $timestamps = false;

    public function kecamatan(){
        return $this->hasMany(Kecamatan::class, 'id_kabupaten', 'id_kabupaten');
    }

    public function provinsi(){
        return $this->belongsTo(Provinsi::class,'id_provinsi', 'id_provinsi');
    }
}

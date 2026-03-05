<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
    protected $table = 'kartu_keluarga';
    protected $primaryKey = 'id_kk';
protected $fillable = [
    'no_kk',
    'kepala_keluarga',
    'alamat',
    'id_rt'
];

public $timestamps = false;

    public function Rt(){
        return $this->belongsTo(RT::class, 'id_rt','id_rt');
    }
     // semua anggota
    public function anggota()
    {
        return $this->hasMany(Penduduk::class, 'id_kk', 'id_kk');
    }

    // kepala keluarga
    public function kepalaKeluarga()
    {
        return $this->hasOne(Penduduk::class, 'id_kk', 'id_kk')
            ->whereHas('hubunganKeluarga', function ($q) {
                $q->where('nama_hubungan', 'Kepala Keluarga');
            });
    }
}

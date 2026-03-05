<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Penduduk;
use App\Models\KartuKeluarga;

class Kelahiran extends Model
{
    protected $table = 'kelahiran';
    protected $primaryKey = 'id_kelahiran';

    protected $fillable = [
        'id_bayi',
        'id_ayah',
        'id_ibu',
        'id_kk',
        'tanggal_lahir',
        'tempat_lahir',
        'penolong_kelahiran',
        'berat_badan',
        'panjang_badan',
    ];

    public function bayi()
    {
        return $this->belongsTo(Penduduk::class, 'id_bayi', 'id_penduduk');
    }

    public function ayah()
    {
        return $this->belongsTo(Penduduk::class, 'id_ayah', 'id_penduduk');
    }

    public function ibu()
    {
        return $this->belongsTo(Penduduk::class, 'id_ibu', 'id_penduduk');
    }

    public function kartukeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class, 'id_kk', 'id_kk');
    }
}
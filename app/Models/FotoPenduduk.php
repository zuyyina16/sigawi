<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoPenduduk extends Model
{
    protected $table = 'foto_penduduk';
    protected $primaryKey = 'id_foto';
    protected $fillable = [
        'id_penduduk',
        'id_hubungan',
        'file_foto'
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }

    public function hubungan()
    {
        return $this->belongsTo(HubunganKeluarga::class, 'id_hubungan', 'id_hubungan');
    }
}


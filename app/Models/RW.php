<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DesaKelurahan;
use App\Models\RT;

class RW extends Model
{
    protected $primaryKey = 'id_rw';
    protected $fillable = [
        'nomor_rw',
        'ketua', 
        'kontak',
        'id_desa_kelurahan',
    ];
    protected $table = 'rw';

    public function RT(){
        return $this->hasMany(RT::class,'id_rw','id_rw');
    }
   public function getKodeDesaAttribute()
{
    // Ambil nomor RW + nama desa lewat relasi desakelurahan
    return $this->nomor_rw . ' - ' . ($this->desakelurahan->nama ?? '-');
}
    public function desakelurahan(){
        return $this->belongsTo(DesaKelurahan::class, 'id_desa_kelurahan', 'id_desa_kelurahan');
    }
        public function getKodeNamaAttribute()
    {
        return $this->kode . ' - ' . $this->nama;
    }
}

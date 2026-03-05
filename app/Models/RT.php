<?php

namespace App\Models;

use App\Models\KartuKeluarga;
use App\Models\RW;
use Illuminate\Database\Eloquent\Model;


class RT extends Model
{
    protected $table = 'rt';
    protected $primaryKey = 'id_rt';
    protected $fillable = [
        'nomor_rt',
        'ketua',
        'kontak',
        'id_rw',
    ];
    
    public function KartuKeluarga(){
        return $this->hasMany(KartuKeluarga::class, 'id_rt', 'id_rt');
    }

    public function rw(){
        return $this->belongsTo(RW::class, 'id_rw', 'id_rw');
    }
    
}

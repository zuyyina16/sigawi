<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HubunganKeluarga extends Model
{
    protected $table='hubungan_keluarga';
    
    protected $primaryKey = 'id_hubungan'; // kalau primary key bukan "id"
    protected $fillable = [
        'nama_hubungan',
        ];
  
    public $timestamps=false;
}
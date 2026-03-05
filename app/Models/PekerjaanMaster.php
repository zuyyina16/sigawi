<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PekerjaanMaster extends Model
{
     protected $table = 'pekerjaan_master';
     protected $primaryKey = 'id_pekerjaan';
     protected $fillable = ['nama_pekerjaan'];
     public $timestamps = false;
}

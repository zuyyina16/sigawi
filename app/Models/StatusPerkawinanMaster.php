<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusPerkawinanMaster extends Model
{
     protected $table = 'status_perkawinan_master';
     protected $fillable = ['nama_status'];
     protected $primaryKey = 'id_status';
     public $timestamps = false;
}

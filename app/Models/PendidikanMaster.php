<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendidikanMaster extends Model
{
    protected $table = 'pendidikan_master';
    protected $fillable = ['nama_pendidikan'];
    protected $primaryKey = 'id_pendidikan' ;
    public $timestamps = false;
}

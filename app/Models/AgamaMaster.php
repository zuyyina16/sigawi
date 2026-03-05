<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgamaMaster extends Model
{
    protected $table = 'agama_master';
    protected $primaryKey = 'id_agama';
    protected $fillable = ['nama_agama'];
    public $timestamps = false;
    
}

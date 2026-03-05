<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKejadian extends Model
{
    protected $table = 'jenis_kejadian';
    protected $fillable = ['nama_kejadian'];
    protected $primaryKey = 'id_jenis';
    public $timestamps = false;
}

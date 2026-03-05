<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';
    protected $primaryKey = 'id_surat_keluar';
    protected $fillable = ['id_surat','tujuan','no_surat'];
    public $timestamps = false;

    public function surat() {
        return $this->belongsTo(Surat::class,'id_surat','id_surat');
    }
}

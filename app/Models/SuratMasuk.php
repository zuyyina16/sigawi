<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuk';
    protected $primaryKey = 'id_surat_masuk';
    protected $fillable = ['id_surat','pengirim','no_surat'];
    public $timestamps = false;

    public function surat() {
        return $this->belongsTo(Surat::class,'id_surat','id_surat');
    }
}

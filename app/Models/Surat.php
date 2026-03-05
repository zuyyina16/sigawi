<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    protected $table = 'surat';
    protected $primaryKey = 'id_surat';
    protected $fillable = ['id_penduduk','id_jenis_surat','tipe','tanggal','keterangan'];
    public $timestamps = false;

    public function penduduk() {
        return $this->belongsTo(Penduduk::class,'id_penduduk','id_penduduk');
    }

    public function jenisSurat() {
        return $this->belongsTo(JenisSurat::class,'id_jenis_surat','id_jenis');
    }

    public function suratMasuk() {
        return $this->hasOne(SuratMasuk::class,'id_surat','id_surat');
    }

    public function suratKeluar() {
        return $this->hasOne(SuratKeluar::class,'id_surat','id_surat');
    }
}

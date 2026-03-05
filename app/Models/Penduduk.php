<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    protected $table = 'penduduk';
    protected $primaryKey = 'id_penduduk';

    protected $fillable = [
        'nik',
        'nama',
        'id_kk',
        'jenis_kelamin',
        'id_hubungan',
        'id_agama',
        'id_pekerjaan',
        'id_pendidikan',
        'id_status',
        'status_hidup'
    ];

    // Aktifkan timestamps karena di migration ada timestamps()
    public $timestamps = true;

    // RELASI
    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class, 'id_kk', 'id_kk');
    }

    public function hubunganKeluarga()
    {
        return $this->belongsTo(HubunganKeluarga::class, 'id_hubungan', 'id_hubungan');
    }

    public function agamaMaster()
    {
        return $this->belongsTo(AgamaMaster::class, 'id_agama', 'id_agama');
    }

    public function pekerjaanMaster()
    {
        return $this->belongsTo(PekerjaanMaster::class, 'id_pekerjaan', 'id_pekerjaan');
    }

    public function pendidikanMaster()
    {
        return $this->belongsTo(PendidikanMaster::class, 'id_pendidikan', 'id_pendidikan');
    }

    public function statusPerkawinan()
    {
        return $this->belongsTo(StatusPerkawinanMaster::class, 'id_status', 'id_status');
    }

        public function kelahiranSebagaiBayi()
    {
        return $this->hasOne(Kelahiran::class, 'id_bayi', 'id_penduduk');
    }

    public function kelahiranSebagaiAyah()
    {
        return $this->hasMany(Kelahiran::class, 'id_ayah', 'id_penduduk');
    }

    public function kelahiranSebagaiIbu()
    {
        return $this->hasMany(Kelahiran::class, 'id_ibu', 'id_penduduk');
    }
    
}
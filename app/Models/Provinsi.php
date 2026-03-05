<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provinsi extends Model
{
    protected $primaryKey = 'id_provinsi';
    protected $fillable = ['nama_provinsi'];
    protected $table = 'provinsi';
    public $timestamps = false;
    
    public function kabupaten()
{
    return $this->hasMany(Kabupaten::class, 'id_provinsi', 'id_provinsi');
}

}

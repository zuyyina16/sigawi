<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penduduk', function (Blueprint $table) {

            $table->id('id_penduduk');

            $table->string('nik')->unique();
            $table->string('nama');

            $table->foreignId('id_kk')
                ->constrained('kartu_keluarga', 'id_kk')
                ->cascadeOnDelete();

            $table->foreignId('id_hubungan')
                ->constrained('hubungan_keluarga', 'id_hubungan')
                ->cascadeOnDelete();

                $table->foreignId('id_pendidikan')
                ->constrained('pendidikan_master','id_pendidikan');

            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->foreignId('id_agama')
                ->constrained('agama_master', 'id_agama')
                ->cascadeOnDelete();

           $table->foreignId('id_pekerjaan')
    ->constrained('pekerjaan_master', 'id_pekerjaan')
    ->cascadeOnDelete();
            $table->foreignId('id_status')
    ->constrained('status_perkawinan_master', 'id_status')
    ->cascadeOnDelete();
            $table->enum('status_hidup', ['hidup','meninggal']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penduduk');
    }
};

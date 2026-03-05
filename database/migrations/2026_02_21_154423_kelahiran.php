<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelahiran', function (Blueprint $table) {
            $table->id('id_kelahiran');

            // bayi (penduduk baru)
            $table->foreignId('id_bayi')
                ->constrained('penduduk', 'id_penduduk')
                ->cascadeOnDelete();

            // ayah
            $table->foreignId('id_ayah')
                ->constrained('penduduk', 'id_penduduk')
                ->cascadeOnDelete();

            // ibu
            $table->foreignId('id_ibu')
                ->constrained('penduduk', 'id_penduduk')
                ->cascadeOnDelete();

            // kartu keluarga tempat bayi masuk
            $table->foreignId('id_kk')
                ->constrained('kartu_keluarga', 'id_kk')
                ->cascadeOnDelete();

            $table->date('tanggal_lahir');
            $table->string('tempat_lahir');
            $table->string('penolong_kelahiran')->nullable();
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('panjang_badan', 5, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelahiran');
    }
};
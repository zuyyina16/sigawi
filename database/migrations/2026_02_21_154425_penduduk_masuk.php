<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penduduk_masuk', function (Blueprint $table) {
            $table->id('id_masuk');

            $table->foreignId('id_penduduk')
                ->constrained('penduduk', 'id_penduduk')
                ->cascadeOnDelete();

            $table->foreignId('id_kk')
                ->nullable()
                ->constrained('kartu_keluarga', 'id_kk')
                ->nullOnDelete();

            $table->text('alamat_asal');
            $table->date('tanggal_masuk');
            $table->string('alasan_pindah')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penduduk_masuk');
    }
};
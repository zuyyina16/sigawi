<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kematian', function (Blueprint $table) {
            $table->id('id_kematian');

            $table->foreignId('id_penduduk')
                ->constrained('penduduk', 'id_penduduk')
                ->cascadeOnDelete();

            $table->date('tanggal_meninggal');
            $table->string('sebab');
            $table->string('tempat_meninggal')->nullable();
            $table->string('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kematian');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('surat', function (Blueprint $table) {
    $table->id('id_surat');

    $table->foreignId('id_penduduk')
          ->constrained('penduduk', 'id_penduduk')
          ->onDelete('cascade');

    $table->foreignId('id_jenis_surat')
          ->constrained('jenis_surat', 'id_jenis')
          ->onDelete('cascade');

    $table->enum('tipe', ['masuk', 'keluar']);

    $table->date('tanggal');
    $table->text('keterangan')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};

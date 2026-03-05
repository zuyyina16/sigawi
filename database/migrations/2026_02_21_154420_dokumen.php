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
    Schema::create('dokumen', function (Blueprint $table) {
        $table->id('id_dokumen');
        $table->foreignId('id_penduduk')->constrained('penduduk','id_penduduk');
        $table->foreignId('id_jenis_dokumen')->constrained('jenis_dokumen','id_jenis');
        $table->string('nomor');
        $table->string('file');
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

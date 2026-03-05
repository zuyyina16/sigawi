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
    Schema::create('pindah_keluar', function (Blueprint $table) {
        $table->id('id_pindah');
        $table->foreignId('id_penduduk')
            ->constrained('penduduk','id_penduduk')
            ->cascadeOnDelete();

        $table->text('alamat_tujuan');
        $table->date('tanggal_pindah');
        $table->string('alasan')->nullable();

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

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
        Schema::create('desa_kelurahan', function (Blueprint $table) {
    $table->id('id_desa_kelurahan');
    $table->string('nama');
    $table->enum('tipe', ['desa', 'kelurahan']);

    $table->foreignId('id_kecamatan')
          ->constrained('kecamatan', 'id_kecamatan')
          ->cascadeOnDelete();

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

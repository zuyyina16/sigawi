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
  Schema::create('surat_keluar', function (Blueprint $table) {
    $table->id('id_surat_keluar');

    $table->foreignId('id_surat')
          ->unique()
          ->constrained('surat', 'id_surat')
          ->onDelete('cascade');

    $table->string('tujuan');
    $table->string('no_surat')->nullable();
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

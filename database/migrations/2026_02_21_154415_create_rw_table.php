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
        Schema::create('rw', function (Blueprint $table) {
             $table->id('id_rw');
    $table->string('nomor_rw');
    $table->string('ketua')->nullable();
    $table->string('kontak')->nullable();

    $table->foreignId('id_desa_kelurahan')
          ->constrained('desa_kelurahan', 'id_desa_kelurahan')
          ->cascadeOnDelete();

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rw');
    }
};

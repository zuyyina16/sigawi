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
        Schema::create('rt', function (Blueprint $table) {
                $table->id('id_rt');
    $table->string('nomor_rt');
    $table->string('ketua')->nullable();
    $table->string('kontak')->nullable();

    $table->foreignId('id_rw')
          ->constrained('rw', 'id_rw')
          ->cascadeOnDelete();

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rt');
    }
};

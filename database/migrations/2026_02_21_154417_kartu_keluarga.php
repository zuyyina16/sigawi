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
    Schema::create('kartu_keluarga', function (Blueprint $table) {
        $table->id('id_kk');
        $table->string('no_kk')->unique();
        $table->string('kepala_keluarga');
        $table->text('alamat');
        $table->foreignId('id_rt')->constrained('rt','id_rt');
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

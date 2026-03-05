<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hubungan_keluarga', function (Blueprint $table) {
            $table->id('id_hubungan');
            $table->string('nama_hubungan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hubungan_keluarga');
    }
};

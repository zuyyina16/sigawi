<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kejadian', function (Blueprint $table) {
            $table->id('id_kejadian');

            $table->foreignId('id_penduduk')
                ->constrained('penduduk', 'id_penduduk')
                ->cascadeOnDelete();

            $table->foreignId('id_jenis_kejadian')
                ->constrained('jenis_kejadian', 'id_jenis')
                ->cascadeOnDelete();

            $table->date('tanggal');
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kejadian');
    }
};

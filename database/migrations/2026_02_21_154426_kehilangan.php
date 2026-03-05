<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kehilangan', function (Blueprint $table) {
            $table->id('id_kehilangan');

            $table->foreignId('id_penduduk')
                ->constrained('penduduk', 'id_penduduk')
                ->cascadeOnDelete();

            $table->string('dokumen_hilang');
            $table->date('tanggal_kehilangan');
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehilangan');
    }
};
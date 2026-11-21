<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blokir_jadwal', function (Blueprint $table) {
            $table->id('id_blokir');

            $table->foreignId('id_layanan')
                ->nullable()
                ->constrained('layanan', 'id_layanan')
                ->cascadeOnDelete();

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('alasan', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blokir_jadwal');
    }
};
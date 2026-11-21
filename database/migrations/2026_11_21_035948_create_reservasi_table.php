<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id('id_reservasi');

            $table->foreignId('id_user')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('kode_reservasi', 20)->unique();
            $table->date('tanggal_reservasi');
            $table->date('tanggal_acara');
            $table->time('waktu_acara');
            $table->string('lokasi_acara', 255);
            $table->text('catatan')->nullable();

            $table->enum('status', [
                'menunggu',
                'dikonfirmasi',
                'ditolak',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
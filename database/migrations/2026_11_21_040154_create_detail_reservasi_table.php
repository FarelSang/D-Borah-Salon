<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_reservasi', function (Blueprint $table) {
            $table->id('id_detail_reservasi');

            $table->foreignId('id_reservasi')
                ->constrained('reservasi', 'id_reservasi')
                ->cascadeOnDelete();

            $table->foreignId('id_layanan')
                ->nullable()
                ->constrained('layanan', 'id_layanan')
                ->nullOnDelete();

            $table->foreignId('id_detail_busana')
                ->nullable()
                ->constrained('detail_busana', 'id_detail_busana')
                ->nullOnDelete();

            $table->unsignedInteger('jumlah');
            $table->decimal('harga', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_reservasi');
    }
};
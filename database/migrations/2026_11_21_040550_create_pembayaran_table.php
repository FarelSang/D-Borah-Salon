<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->foreignId('id_reservasi')
                ->constrained('reservasi', 'id_reservasi')
                ->cascadeOnDelete();

            $table->enum('metode_pembayaran', [
                'tunai',
                'transfer',
                'qris'
            ]);

            $table->decimal('jumlah_bayar', 12, 2);
            $table->dateTime('tanggal_pembayaran')->nullable();

            $table->enum('status', [
                'menunggu',
                'berhasil',
                'ditolak'
            ])->default('menunggu');

            $table->string('bukti_pembayaran', 255)->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};

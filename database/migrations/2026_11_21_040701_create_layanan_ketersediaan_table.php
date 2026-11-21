<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_ketersediaan', function (Blueprint $table) {
            $table->id('id_ketersediaan');

            $table->foreignId('id_layanan')
                ->constrained('layanan', 'id_layanan')
                ->cascadeOnDelete();

            $table->enum('hari', [
                'senin',
                'selasa',
                'rabu',
                'kamis',
                'jumat',
                'sabtu',
                'minggu'
            ]);

            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->unique(['id_layanan', 'hari']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_ketersediaan');
    }
};
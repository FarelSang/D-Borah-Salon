<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('busana', function (Blueprint $table) {
            $table->id('id_busana');

            $table->foreignId('id_kategori')
                ->constrained('kategori', 'id_kategori')
                ->cascadeOnDelete();

            $table->string('nama_busana', 150);
            $table->text('deskripsi');
            $table->decimal('harga_sewa', 12, 2);
            $table->string('foto', 255)->nullable();
            $table->enum('status', ['tersedia', 'nonaktif'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('busana');
    }
};
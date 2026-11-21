<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_busana', function (Blueprint $table) {
            $table->id('id_detail_busana');

            $table->foreignId('id_busana')
                ->constrained('busana', 'id_busana')
                ->cascadeOnDelete();

            $table->string('ukuran', 10);
            $table->unsignedInteger('stok')->default(0);
            $table->timestamps();

            $table->unique(['id_busana', 'ukuran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_busana');
    }
};
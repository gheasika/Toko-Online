<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up(): void
    {
    Schema::create('detail_pesanans', function (Blueprint $table) {
        $table->id();

        $table->foreignId('pesanan_id')
            ->constrained('pesanans')
            ->cascadeOnDelete();

        $table->foreignId('produk_id')
            ->constrained('produks')
            ->restrictOnDelete();

        $table->unsignedInteger('jumlah');

        $table->decimal('harga', 12, 2);

        $table->timestamps();

        $table->unique(['pesanan_id', 'produk_id']);
    });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanans');
    }
};

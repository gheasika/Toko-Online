<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
    Schema::create('pesanans', function (Blueprint $table) {
        $table->id();

        $table->foreignId('pelanggan_id')
            ->constrained('pelanggans')
            ->restrictOnDelete();

        $table->date('tanggal_pesanan');

        $table->enum('status', [
            'pending',
            'diproses',
            'dikirim',
            'selesai'
        ])->default('pending');

        $table->decimal('total_harga', 12, 2)->default(0);

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};

<?php

namespace Database\Factories;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

class DetailPesananFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pesanan_id' => Pesanan::factory(),
            'produk_id' => Produk::factory(),
            'jumlah' => fake()->numberBetween(1, 5),
            'harga' => fake()->numberBetween(10000, 500000),
        ];
    }
}

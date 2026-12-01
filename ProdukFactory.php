<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukFactory extends Factory
{
    public function definition(): array
    {
        $namaProduk = [
            'Kopi Arabika',k
            'Kopi Robusta',
            'Teh Hijau',
            'Teh Melati',
            'Susu Cokelat',
            'Susu UHT',
            'Roti Cokelat',
            'Roti Keju',
            'Biskuit Cokelat',
            'Keripik Kentang',
            'Keripik Singkong',
            'Air Mineral',
            'Jus Jeruk',
            'Jus Mangga',
            'Cokelat Batang',
        ];

        return [
            'nama_produk' => fake()->unique()->randomElement($namaProduk),
            'harga' => fake()->randomElement([
                5000, 8000, 10000, 12000, 15000,
                18000, 20000, 25000, 30000
            ]),
            'stok' => fake()->numberBetween(5, 100),
        ];
    }
}

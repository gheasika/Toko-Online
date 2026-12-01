<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;

class PesananFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pelanggan_id' => Pelanggan::factory(),
            'tanggal_pesanan' => fake()->dateTimeBetween(
                '-30 days',
                'now'
            )->format('Y-m-d'),
            'status' => fake()->randomElement([
                'pending',
                'diproses',
                'dikirim',
                'selesai'
            ]),
            'total_harga' => 0,
        ];
    }
}

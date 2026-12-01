<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PelangganFactory extends Factory
{
    public function definition(): array
    {
        $pelanggan = [
            [
                'nama' => 'Andi Pratama',
                'email' => 'andi@gmail.com',
                'telepon' => '081234567801',
                'alamat' => 'Jl. Malioboro No. 10, Yogyakarta',
            ],
            [
                'nama' => 'Siti Rahmawati',
                'email' => 'siti@gmail.com',
                'telepon' => '081234567802',
                'alamat' => 'Jl. Kaliurang No. 15, Sleman',
            ],
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'telepon' => '081234567803',
                'alamat' => 'Jl. Parangtritis No. 20, Bantul',
            ],
            [
                'nama' => 'Dewi Anggraini',
                'email' => 'dewi@gmail.com',
                'telepon' => '081234567804',
                'alamat' => 'Jl. Magelang No. 12, Yogyakarta',
            ],
            [
                'nama' => 'Rizky Firmansyah',
                'email' => 'rizky@gmail.com',
                'telepon' => '081234567805',
                'alamat' => 'Jl. Wates No. 8, Kulon Progo',
            ],
            [
                'nama' => 'Putri Amelia',
                'email' => 'putri@gmail.com',
                'telepon' => '081234567806',
                'alamat' => 'Jl. Gejayan No. 25, Sleman',
            ],
            [
                'nama' => 'Agus Setiawan',
                'email' => 'agus@gmail.com',
                'telepon' => '081234567807',
                'alamat' => 'Jl. Imogiri No. 17, Bantul',
            ],
            [
                'nama' => 'Rina Lestari',
                'email' => 'rina@gmail.com',
                'telepon' => '081234567808',
                'alamat' => 'Jl. Godean No. 30, Sleman',
            ],
            [
                'nama' => 'Fajar Nugroho',
                'email' => 'fajar@gmail.com',
                'telepon' => '081234567809',
                'alamat' => 'Jl. Solo No. 45, Yogyakarta',
            ],
            [
                'nama' => 'Nadia Safitri',
                'email' => 'nadia@gmail.com',
                'telepon' => '081234567810',
                'alamat' => 'Jl. Bantul No. 21, Yogyakarta',
            ],
        ];

        return fake()->unique()->randomElement($pelanggan);
    }
}

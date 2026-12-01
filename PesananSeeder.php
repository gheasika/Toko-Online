<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Database\Seeder;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        $pelanggans = Pelanggan::all();

        $produks = Produk::where('stok', '>', 0)->get();

        if ($pelanggans->isEmpty() || $produks->isEmpty()) {
            throw new \RuntimeException(
                'Data pelanggan atau produk belum tersedia.'
            );
        }

        for ($i = 0; $i < 20; $i++) {

            $pelanggan = $pelanggans->random();

            $pesanan = Pesanan::factory()
                ->for($pelanggan, 'pelanggan')
                ->create([
                    'total_harga' => 0
                ]);

            $produkDipilih = $produks->random(
                min(rand(1, 3), $produks->count())
            );

            $total = 0;

            foreach ($produkDipilih as $produk) {

                $jumlah = rand(1, min(3, $produk->stok));

                $harga = (float) $produk->harga;

                DetailPesanan::factory()
                    ->for($pesanan, 'pesanan')
                    ->for($produk, 'produk')
                    ->create([
                        'jumlah' => $jumlah,
                        'harga' => $harga,
                    ]);

                $total += $jumlah * $harga;
            }

            $pesanan->update([
                'total_harga' => $total
            ]);
        }
    }w
}
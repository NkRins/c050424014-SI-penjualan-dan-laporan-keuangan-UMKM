<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Produk::create([
            'nama_produk' => 'Beras Premium 5kg',
            'harga' => 75000,
            'stok' => 20,
        ]);

        Produk::create([
            'nama_produk' => 'Minyak Goreng 2L',
            'harga' => 38000,
            'stok' => 15,
        ]);

        Produk::create([
            'nama_produk' => 'Gula Pasir 1kg',
            'harga' => 16000,
            'stok' => 50,
        ]);

        Produk::create([
            'nama_produk' => 'Telur Ayam 1kg',
            'harga' => 28000,
            'stok' => 10,
        ]);

        Produk::create([
            'nama_produk' => 'Kopi Kapal Api 165g',
            'harga' => 12500,
            'stok' => 30,
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pelanggan::create([
            'nama_pelanggan' => 'Budi Santoso',
            'alamat' => 'Jl. Merdeka No. 10',
            'no_telpon' => '08123456789',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => 'Siti Aminah',
            'alamat' => 'Jl. Melati No. 5',
            'no_telpon' => '08198765432',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => 'Pelanggan Umum',
            'alamat' => '-',
            'no_telpon' => '-',
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'username' => 'Admin_UMKM',
            'email' => 'admin@umkm.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'username' => 'Kasir_UMKM',
            'email' => 'kasir@umkm.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        User::create([
            'username' => 'Owner_UMKM',
            'email' => 'owner@umkm.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        $this->call([
            ProdukSeeder::class,
            PelangganSeeder::class,
            LaporanKeuanganSeeder::class,
        ]);
    }
}

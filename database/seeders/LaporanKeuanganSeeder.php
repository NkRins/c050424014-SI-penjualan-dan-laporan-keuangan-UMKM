<?php

namespace Database\Seeders;

use App\Models\LaporanKeuangan;
use Illuminate\Database\Seeder;

class LaporanKeuanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LaporanKeuangan::create([
            'periode' => '2024-01',
            'total_pendapatan' => 12500000,
            'total_pengeluaran' => 8000000,
            'laba_bersih' => 4500000,
        ]);

        LaporanKeuangan::create([
            'periode' => '2024-02',
            'total_pendapatan' => 14200000,
            'total_pengeluaran' => 9100000,
            'laba_bersih' => 5100000,
        ]);

        LaporanKeuangan::create([
            'periode' => '2024-03',
            'total_pendapatan' => 11800000,
            'total_pengeluaran' => 7500000,
            'laba_bersih' => 4300000,
        ]);

        LaporanKeuangan::create([
            'periode' => '2024-04',
            'total_pendapatan' => 16500000,
            'total_pengeluaran' => 10200000,
            'laba_bersih' => 6300000,
        ]);
    }
}

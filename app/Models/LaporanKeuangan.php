<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaporanKeuangan extends Model
{
    use HasFactory;

    protected $table = 'laporan_keuangan';
    protected $primaryKey = 'id_laporan';
    public $timestamps = true;

    protected $fillable = [
        'periode',
        'total_pendapatan',
        'total_pengeluaran',
        'laba_bersih',
    ];

    protected $casts = [
        'total_pendapatan' => 'integer',
        'total_pengeluaran' => 'integer',
        'laba_bersih' => 'integer',
    ];

    // Relasi dengan Transaksi
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_laporan', 'id_laporan');
    }
}

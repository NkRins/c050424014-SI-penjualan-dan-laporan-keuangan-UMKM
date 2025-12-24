<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = true;

    protected $fillable = [
        'tgl_pembayaran',
        'metode_pembayaran',
        'jumlah_bayar',
        'kembalian',
    ];

    protected $dates = [
        'tgl_pembayaran',
    ];

    protected $casts = [
        'jumlah_bayar' => 'integer',
        'kembalian' => 'integer',
    ];

    // Relasi dengan Transaksi
    public function transaksi()
    {
        return $this->hasOne(Transaksi::class, 'id_pembayaran', 'id_pembayaran');
    }
}

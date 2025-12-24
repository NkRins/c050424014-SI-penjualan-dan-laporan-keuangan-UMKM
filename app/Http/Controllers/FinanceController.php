<?php

namespace App\Http\Controllers;

use App\Models\LaporanKeuangan;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(): View
    {
        $finances = LaporanKeuangan::orderBy('periode', 'desc')->paginate(12);

        return view('finance.index', [
            'finances' => $finances,
        ]);
    }

    public function show(LaporanKeuangan $laporan): View
    {
        $laporan->load('transaksi.details.produk');

        return view('finance.show', [
            'laporan' => $laporan,
        ]);
    }

    public function printReport(LaporanKeuangan $laporan): View
    {
        $laporan->load('transaksi.details.produk');

        return view('finance.print', [
            'laporan' => $laporan,
        ]);
    }
}

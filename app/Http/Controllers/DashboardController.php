<?php

namespace App\Http\Controllers;

use App\Models\LaporanKeuangan;
use App\Models\Produk;
use App\Models\Pelanggan;
use App\Services\GeminiService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    public function index(): View
    {
        $finance = LaporanKeuangan::orderBy('periode', 'desc')->limit(4)->get();
        $products = Produk::all();
        $customers = Pelanggan::all();
        
        $lowStockProducts = Produk::where('stok', '<', 20)->get();
        
        // Get AI advice
        $advice = 'Menganalisis data keuangan Anda...';
        try {
            $advice = $this->geminiService->getFinancialAdvice($finance->toArray());
        } catch (\Exception $e) {
            $advice = 'Maaf, sistem AI sedang tidak tersedia untuk saat ini.';
        }

        return view('dashboard.index', [
            'finance' => $finance,
            'products' => $products,
            'customers' => $customers,
            'lowStockProducts' => $lowStockProducts,
            'advice' => $advice,
        ]);
    }
}

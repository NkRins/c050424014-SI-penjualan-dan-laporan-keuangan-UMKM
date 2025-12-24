<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Pembayaran;
use App\Models\LaporanKeuangan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class POSController extends Controller
{
    public function index(): View
    {
        $products = Produk::all();
        $customers = Pelanggan::all();

        return view('pos.index', [
            'products' => $products,
            'customers' => $customers,
        ]);
    }

    public function processTransaction(Request $request): RedirectResponse
    {
        // Parse items from JSON string if needed
        $items = $request->input('items');
        if (is_string($items)) {
            $items = json_decode($items, true);
            $request->merge(['items' => $items]);
        }

        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
            'jumlah_bayar' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.id_produk' => 'required|exists:produk,id_produk',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga_satuan' => 'required|numeric',
            'items.*.subtotal' => 'required|numeric',
        ]);

        try {
            \DB::beginTransaction();

            // Calculate totals
            $totalHarga = array_sum(array_column($validated['items'], 'subtotal'));
            $ppn = $totalHarga * 0.11;
            $totalWithTax = $totalHarga + $ppn;
            $kembalian = $validated['jumlah_bayar'] - $totalWithTax;

            // Get current period for laporan
            $currentPeriode = now()->format('Y-m');
            $laporan = LaporanKeuangan::firstOrCreate(
                ['periode' => $currentPeriode],
                [
                    'total_pendapatan' => 0,
                    'total_pengeluaran' => 0,
                    'laba_bersih' => 0,
                ]
            );

            // Create pembayaran
            $pembayaran = Pembayaran::create([
                'tgl_pembayaran' => now(),
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'jumlah_bayar' => $validated['jumlah_bayar'],
                'kembalian' => max(0, $kembalian),
            ]);

            // Create transaksi
            $transaksi = Transaksi::create([
                'id_user' => auth()->user()->id_user ?? 1,
                'id_pelanggan' => $validated['id_pelanggan'],
                'id_laporan' => $laporan->id_laporan,
                'id_pembayaran' => $pembayaran->id_pembayaran,
                'tgl_transaksi' => now(),
                'total_harga' => $totalWithTax,
            ]);

            // Create detail transaksi
            foreach ($validated['items'] as $item) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_produk' => $item['id_produk'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Update stok produk
                $produk = Produk::find($item['id_produk']);
                $produk->decrement('stok', $item['jumlah']);
            }

            // Update laporan keuangan
            $laporan->increment('total_pendapatan', $totalWithTax);

            \DB::commit();

            return redirect()->route('pos.index')
                ->with('success', 'Transaksi berhasil diproses! Total: Rp ' . number_format($totalWithTax, 0, ',', '.'));
        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }
}

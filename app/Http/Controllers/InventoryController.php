<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class InventoryController extends Controller
{
    public function index(): View
    {
        $products = Produk::all();

        return view('inventory.index', [
            'products' => $products,
        ]);
    }

    public function create(): View
    {
        return view('inventory.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Produk::create($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Produk $produk): View
    {
        return view('inventory.edit', [
            'produk' => $produk,
        ]);
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $produk->update($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        $produk->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}

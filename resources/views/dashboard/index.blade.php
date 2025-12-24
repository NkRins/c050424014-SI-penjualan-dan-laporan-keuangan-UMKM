@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8 animate-in fade-in duration-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Halo, {{ auth()->user()?->username ?? 'UMKM Manager' }}! 👋</h1>
            <p class="text-slate-500">Berikut adalah ringkasan penjualan UMKM hari ini.</p>
        </div>
        <div class="text-right">
            <p class="text-sm font-medium text-slate-400">Periode Saat Ini</p>
            <p class="text-lg font-bold text-slate-700">{{ now()->locale('id')->format('F Y') }}</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center space-x-4">
            <div class="p-3 rounded-xl bg-emerald-500">
                <i class="fas fa-dollar-sign text-white text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">Total Pendapatan</p>
                <div class="flex items-center space-x-2">
                    <h3 class="text-2xl font-bold text-slate-800">
                        Rp {{ $finance->sum('total_pendapatan') > 0 ? number_format($finance->sum('total_pendapatan') / 1000000, 1, ',', '.') : '0' }}M
                    </h3>
                    <span class="text-xs font-bold px-1.5 py-0.5 rounded bg-green-100 text-green-600">+12%</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center space-x-4">
            <div class="p-3 rounded-xl bg-blue-500">
                <i class="fas fa-shopping-bag text-white text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">Produk Terjual</p>
                <div class="flex items-center space-x-2">
                    <h3 class="text-2xl font-bold text-slate-800">452</h3>
                    <span class="text-xs font-bold px-1.5 py-0.5 rounded bg-green-100 text-green-600">+8%</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center space-x-4">
            <div class="p-3 rounded-xl bg-indigo-500">
                <i class="fas fa-users text-white text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">Pelanggan Baru</p>
                <div class="flex items-center space-x-2">
                    <h3 class="text-2xl font-bold text-slate-800">{{ $customers->count() }}</h3>
                    <span class="text-xs font-bold px-1.5 py-0.5 rounded bg-red-100 text-red-600">-5%</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center space-x-4">
            <div class="p-3 rounded-xl bg-violet-500">
                <i class="fas fa-chart-line text-white text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">Laba Bersih</p>
                <div class="flex items-center space-x-2">
                    <h3 class="text-2xl font-bold text-slate-800">
                        Rp {{ $finance->sum('laba_bersih') > 0 ? number_format($finance->sum('laba_bersih') / 1000000, 1, ',', '.') : '0' }}M
                    </h3>
                    <span class="text-xs font-bold px-1.5 py-0.5 rounded bg-green-100 text-green-600">+15%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
        <!-- Finance Summary -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Data Keuangan Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="pb-3 font-semibold text-slate-400 text-sm">Periode</th>
                            <th class="pb-3 font-semibold text-slate-400 text-sm">Pendapatan</th>
                            <th class="pb-3 font-semibold text-slate-400 text-sm">Pengeluaran</th>
                            <th class="pb-3 font-semibold text-slate-400 text-sm">Laba Bersih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($finance as $item)
                            <tr>
                                <td class="py-3 font-bold text-slate-800">{{ $item->periode }}</td>
                                <td class="py-3 text-slate-600">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                                <td class="py-3 text-red-500">Rp {{ number_format($item->total_pengeluaran, 0, ',', '.') }}</td>
                                <td class="py-3 text-green-600 font-bold">Rp {{ number_format($item->laba_bersih, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-3 text-center text-slate-500">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
        <h3 class="text-lg font-bold text-slate-800 mb-4">Stok Hampir Habis</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="pb-3 font-semibold text-slate-400 text-sm">Produk</th>
                        <th class="pb-3 font-semibold text-slate-400 text-sm">Sisa Stok</th>
                        <th class="pb-3 font-semibold text-slate-400 text-sm">Harga Satuan</th>
                        <th class="pb-3 font-semibold text-slate-400 text-sm">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($lowStockProducts as $product)
                        <tr class="group">
                            <td class="py-4 font-medium text-slate-800">{{ $product->nama_produk }}</td>
                            <td class="py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-bold {{ $product->stok <= 10 ? 'bg-red-100 text-red-600' : 'bg-orange-100 text-orange-600' }}">
                                    {{ $product->stok }} Unit
                                </span>
                            </td>
                            <td class="py-4 text-slate-600">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="py-4">
                                <a href="{{ route('inventory.edit', $product->id_produk) }}" class="text-blue-600 font-bold text-sm hover:underline">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-slate-500">Semua stok normal</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

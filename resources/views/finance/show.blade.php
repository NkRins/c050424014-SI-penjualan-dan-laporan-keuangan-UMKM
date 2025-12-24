@extends('layout')

@section('title', 'Detail Laporan - ' . $laporan->periode)

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Laporan Keuangan {{ $laporan->periode }}</h1>
            <p class="text-slate-500">Detail transaksi untuk periode ini</p>
        </div>
        <a href="{{ route('finance.print', $laporan->id_laporan) }}" class="bg-blue-600 text-white px-4 py-2 rounded-xl flex items-center gap-2 hover:bg-blue-700 transition-colors">
            <i class="fas fa-print"></i> Cetak
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 font-medium">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-green-600 mt-2">Rp {{ number_format($laporan->total_pendapatan, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-dollar-sign text-4xl text-green-100"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 font-medium">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-red-600 mt-2">Rp {{ number_format($laporan->total_pengeluaran, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-money-bill-wave text-4xl text-red-100"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 font-medium">Laba Bersih</p>
                    <p class="text-2xl font-bold text-blue-600 mt-2">Rp {{ number_format($laporan->laba_bersih, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-chart-line text-4xl text-blue-100"></i>
            </div>
        </div>
    </div>

    <!-- Transactions -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-800">Transaksi</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 font-bold text-slate-600 text-sm">ID</th>
                        <th class="px-6 py-4 font-bold text-slate-600 text-sm">Tanggal</th>
                        <th class="px-6 py-4 font-bold text-slate-600 text-sm">Pelanggan</th>
                        <th class="px-6 py-4 font-bold text-slate-600 text-sm">Total</th>
                        <th class="px-6 py-4 font-bold text-slate-600 text-sm">Metode</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($laporan->transaksi as $transaksi)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-800">#{{ $transaksi->id_transaksi }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $transaksi->tgl_transaksi->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $transaksi->pelanggan->nama_pelanggan }}</td>
                            <td class="px-6 py-4 font-bold text-slate-800">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-600">
                                    {{ ucfirst($transaksi->pembayaran->metode_pembayaran) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-slate-500">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('finance.index') }}" class="inline-block bg-slate-200 text-slate-800 px-4 py-2 rounded-lg hover:bg-slate-300 transition-colors font-bold">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>
@endsection

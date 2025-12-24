@extends('layout')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-slate-900">Laporan Keuangan</h1>
        <button class="bg-white border border-slate-200 text-slate-600 px-4 py-2 rounded-xl flex items-center gap-2 hover:bg-slate-50 transition-colors" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Laporan
        </button>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 font-bold text-slate-600 text-sm">Periode</th>
                    <th class="px-6 py-4 font-bold text-slate-600 text-sm">Pendapatan</th>
                    <th class="px-6 py-4 font-bold text-slate-600 text-sm">Pengeluaran</th>
                    <th class="px-6 py-4 font-bold text-slate-600 text-sm">Laba Bersih</th>
                    <th class="px-6 py-4 font-bold text-slate-600 text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($finances as $finance)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-800">{{ $finance->periode }}</td>
                        <td class="px-6 py-4 text-slate-600">Rp {{ number_format($finance->total_pendapatan, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-red-500">Rp {{ number_format($finance->total_pengeluaran, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-green-600 font-bold">Rp {{ number_format($finance->laba_bersih, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('finance.show', $finance->id_laporan) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-slate-500">Belum ada laporan keuangan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($finances->hasPages())
        <div class="flex justify-center mt-8">
            {{ $finances->links() }}
        </div>
    @endif
</div>
@endsection

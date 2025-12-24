@extends('layout')

@section('title', 'Manajemen Inventori')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-slate-900">Manajemen Inventori</h1>
        <a href="{{ route('inventory.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-xl flex items-center gap-2 hover:bg-blue-700 transition-colors">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 font-bold text-slate-600 text-sm">ID</th>
                    <th class="px-6 py-4 font-bold text-slate-600 text-sm">Nama Produk</th>
                    <th class="px-6 py-4 font-bold text-slate-600 text-sm">Harga</th>
                    <th class="px-6 py-4 font-bold text-slate-600 text-sm">Stok</th>
                    <th class="px-6 py-4 font-bold text-slate-600 text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($products as $produk)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-500 text-sm">#{{ $produk->id_produk }}</td>
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $produk->nama_produk }}</td>
                        <td class="px-6 py-4 text-slate-600">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $produk->stok < 15 ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                                {{ $produk->stok }} Unit
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('inventory.edit', $produk->id_produk) }}" class="text-blue-600 hover:text-blue-800 mr-4 font-medium">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('inventory.destroy', $produk->id_produk) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-slate-500">Belum ada produk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

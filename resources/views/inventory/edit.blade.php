@extends('layout')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Edit Produk</h1>

    <form action="{{ route('inventory.update', $produk->id_produk) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Nama Produk</label>
            <input 
                type="text" 
                name="nama_produk"
                value="{{ old('nama_produk', $produk->nama_produk) }}"
                class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                required
            />
            @error('nama_produk')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Harga</label>
            <input 
                type="number" 
                name="harga"
                value="{{ old('harga', $produk->harga) }}"
                class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                required
            />
            @error('harga')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Stok</label>
            <input 
                type="number" 
                name="stok"
                value="{{ old('stok', $produk->stok) }}"
                class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                required
            />
            @error('stok')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4">
            <button 
                type="submit"
                class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors font-bold"
            >
                Simpan Perubahan
            </button>
            <a 
                href="{{ route('inventory.index') }}"
                class="flex-1 bg-slate-200 text-slate-800 px-4 py-2 rounded-lg hover:bg-slate-300 transition-colors font-bold text-center"
            >
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

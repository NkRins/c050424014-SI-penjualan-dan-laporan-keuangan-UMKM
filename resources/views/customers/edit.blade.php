@extends('layout')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Edit Pelanggan</h1>

    <form action="{{ route('customers.update', $pelanggan->id_pelanggan) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Nama Pelanggan</label>
            <input 
                type="text" 
                name="nama_pelanggan"
                value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}"
                class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                required
            />
            @error('nama_pelanggan')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Alamat</label>
            <textarea 
                name="alamat"
                class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                rows="3"
                required
            >{{ old('alamat', $pelanggan->alamat) }}</textarea>
            @error('alamat')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Nomor Telepon</label>
            <input 
                type="tel" 
                name="no_telpon"
                value="{{ old('no_telpon', $pelanggan->no_telpon) }}"
                class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                required
            />
            @error('no_telpon')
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
                href="{{ route('customers.index') }}"
                class="flex-1 bg-slate-200 text-slate-800 px-4 py-2 rounded-lg hover:bg-slate-300 transition-colors font-bold text-center"
            >
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

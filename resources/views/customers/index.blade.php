@extends('layout')

@section('title', 'Daftar Pelanggan')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-slate-900">Daftar Pelanggan</h1>
        <a href="{{ route('customers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-xl flex items-center gap-2 hover:bg-blue-700 transition-colors">
            <i class="fas fa-plus"></i> Tambah Pelanggan
        </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($customers as $customer)
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-3">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 p-3 rounded-full text-blue-600">
                        <i class="fas fa-user text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">{{ $customer->nama_pelanggan }}</h4>
                        <p class="text-xs text-slate-400">ID: PEL-{{ $customer->id_pelanggan }}</p>
                    </div>
                </div>
                <div class="text-sm text-slate-600 space-y-1">
                    <p class="flex items-center gap-2">
                        <span class="text-slate-400 font-bold w-12 text-xs">TELP</span>
                        {{ $customer->no_telpon }}
                    </p>
                    <p class="flex items-center gap-2">
                        <span class="text-slate-400 font-bold w-12 text-xs">ALAMAT</span>
                        {{ $customer->alamat }}
                    </p>
                </div>
                <div class="flex gap-2 pt-2">
                    <a href="{{ route('customers.edit', $customer->id_pelanggan) }}" class="flex-1 bg-blue-50 text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-100 transition-colors font-bold text-sm text-center">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('customers.destroy', $customer->id_pelanggan) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-50 text-red-600 px-3 py-2 rounded-lg hover:bg-red-100 transition-colors font-bold text-sm" onclick="return confirm('Yakin ingin menghapus?')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-slate-500">
                <i class="fas fa-users text-6xl opacity-20 mb-4"></i>
                <p>Belum ada pelanggan</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

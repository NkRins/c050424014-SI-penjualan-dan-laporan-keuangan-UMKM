@extends('layout')

@section('title', 'Log Aktivitas Sistem')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-slate-900">Log Aktivitas Sistem</h1>
    <div class="space-y-4">
        @forelse($logs as $log)
            <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                        <i class="fas fa-history"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800">
                            <strong>{{ $log->user_aktif }}</strong> melakukan aksi <strong>{{ strtoupper($log->aksi) }}</strong>
                        </p>
                        <p class="text-xs text-slate-400">Tabel: {{ $log->nama_tabel }}</p>
                    </div>
                </div>
                <span class="text-xs font-medium text-slate-400">{{ $log->waktu->diffForHumans() }}</span>
            </div>
        @empty
            <div class="text-center py-12 text-slate-500">
                <i class="fas fa-history text-6xl opacity-20 mb-4"></i>
                <p>Belum ada aktivitas</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($logs->hasPages())
        <div class="flex justify-center mt-8">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection

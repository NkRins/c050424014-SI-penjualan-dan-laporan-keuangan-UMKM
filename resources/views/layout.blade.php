<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI-UMKM Pintar - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="min-h-screen bg-slate-50">
        <!-- Sidebar -->
        <div class="w-64 h-screen border-r border-slate-200 bg-white flex flex-col fixed left-0 top-0">
            <div class="p-6">
                <div class="flex items-center space-x-2 text-blue-600">
                    <div class="bg-blue-600 p-2 rounded-lg text-white">
                        <i class="fas fa-chart-pie text-lg"></i>
                    </div>
                    <h1 class="text-xl font-bold tracking-tight text-slate-800">SI-UMKM</h1>
                </div>
            </div>

            <nav class="flex-1 px-4 space-y-2">
                <a href="{{ route('dashboard.index') }}" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('dashboard.index') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-100' }}">
                    <i class="fas fa-home text-lg"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('pos.index') }}" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('pos.index') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-100' }}">
                    <i class="fas fa-cash-register text-lg"></i>
                    <span class="font-medium">Kasir (POS)</span>
                </a>
                <a href="{{ route('inventory.index') }}" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('inventory.index') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-100' }}">
                    <i class="fas fa-box text-lg"></i>
                    <span class="font-medium">Inventori</span>
                </a>
                <a href="{{ route('customers.index') }}" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('customers.index') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-100' }}">
                    <i class="fas fa-users text-lg"></i>
                    <span class="font-medium">Pelanggan</span>
                </a>
                <a href="{{ route('finance.index') }}" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('finance.index') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-100' }}">
                    <i class="fas fa-chart-bar text-lg"></i>
                    <span class="font-medium">Laporan Keuangan</span>
                </a>
                <a href="{{ route('logs.index') }}" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('logs.index') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-100' }}">
                    <i class="fas fa-history text-lg"></i>
                    <span class="font-medium">Log Aktivitas</span>
                </a>
            </nav>

            <div class="p-4 border-t border-slate-100 space-y-2">
                @auth
                    <div class="px-4 py-3 text-sm text-slate-600 font-medium">
                        <i class="fas fa-user-circle mr-2"></i>{{ auth()->user()->username }}
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-red-500 hover:bg-red-50 transition-all">
                            <i class="fas fa-sign-out-alt text-lg"></i>
                            <span class="font-medium">Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-blue-600 hover:bg-blue-50 transition-all">
                        <i class="fas fa-sign-in-alt text-lg"></i>
                        <span class="font-medium">Login</span>
                    </a>
                @endauth
            </div>
        </div>

        <!-- Main Content -->
        <main class="ml-64 p-8">
            <!-- Header Bar -->
            <div class="mb-8 flex justify-end items-center space-x-6">
                <div class="flex items-center space-x-3">
                    <div class="text-right">
                        <p class="text-sm font-bold text-slate-800 leading-none">{{ auth()->user()->username ?? 'Admin' }}</p>
                        <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest">{{ ucfirst(auth()->user()->role ?? 'Administrator') }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(auth()->user()->username ?? 'A', 0, 1)) }}
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-600">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-600">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-600">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Content -->
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>

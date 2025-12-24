<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SI UMKM Pintar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-500 via-blue-600 to-indigo-700 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo/Header -->
        <div class="text-center mb-8 animate-in fade-in duration-500">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full mb-4 shadow-lg">
                <i class="fas fa-store text-3xl text-blue-600"></i>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2">SI UMKM</h1>
            <p class="text-blue-100">Sistem Informasi Pintar untuk UMKM</p>
        </div>

        <!-- Login Form -->
        <div class="bg-white rounded-2xl shadow-2xl p-8 animate-in fade-in slide-in-from-bottom duration-500 delay-100">
            <h2 class="text-2xl font-bold text-slate-800 mb-6">Masuk Sekarang</h2>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    @foreach ($errors->all() as $error)
                        <p class="text-red-600 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="admin@umkm.com"
                    >
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 rounded-lg transition-all duration-200 transform hover:scale-105 active:scale-95 flex items-center justify-center space-x-2 mt-6"
                >
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Masuk</span>
                </button>
            </form>

            <!-- Demo Credentials Info -->
            <div class="mt-6 pt-6 border-t border-slate-200">
                <p class="text-xs text-slate-600 mb-3 font-semibold">Demo Credentials:</p>
                <div class="space-y-2 text-xs text-slate-600">
                    <div class="bg-blue-50 p-3 rounded border border-blue-200">
                        <p class="font-mono"><strong>Admin:</strong> admin@umkm.com</p>
                    </div>
                    <div class="bg-green-50 p-3 rounded border border-green-200">
                        <p class="font-mono"><strong>Kasir:</strong> kasir@umkm.com</p>
                    </div>
                    <div class="bg-purple-50 p-3 rounded border border-purple-200">
                        <p class="font-mono"><strong>Owner:</strong> owner@umkm.com</p>
                    </div>
                    <p class="text-center mt-2">Password: <strong class="font-mono">password</strong></p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8 text-blue-100 text-sm">
            <p>© 2024 SI UMKM Pintar. All rights reserved.</p>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'PINJAMYUK') }} - Sistem Peminjaman Peralatan Fotografi</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-slate-900 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo & Menu Kiri -->
                <div class="flex items-center space-x-6">
                    <a href="{{ url('/') }}" class="text-xl font-black tracking-wider uppercase text-amber-400 flex items-center">
                        <i class="fa-solid fa-camera-retro mr-2"></i>PINJAMYUK
                    </a>
                    
                    <!-- Menu Navigasi Utama -->
                    <div class="hidden md:flex items-center space-x-2">
                        <a href="{{ url('/') }}" class="text-sm font-medium text-gray-300 hover:text-white px-3 py-2 rounded-md transition">Home</a>
                        <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-gray-300 hover:text-white px-3 py-2 rounded-md transition">Katalog</a>
                        <a href="{{ route('about') ?? '#' }}" class="text-sm font-medium text-gray-300 hover:text-white px-3 py-2 rounded-md transition">Tentang</a>
                        <a href="{{ route('contact') ?? '#' }}" class="text-sm font-medium text-gray-300 hover:text-white px-3 py-2 rounded-md transition">Hubungi Kami</a>
                    </div>
                </div>

                <!-- Bagian Kanan (Auth & Dashboard) -->
                <div class="flex items-center space-x-4">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="text-sm bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold px-4 py-2 rounded-lg transition">Dashboard Admin</a>
                        @else
                            <a href="{{ route('peminjam.dashboard') }}" class="text-sm bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold px-4 py-2 rounded-lg transition">Dashboard Peminjam</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-gray-300 hover:text-red-400 font-medium px-3 py-2">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-300 hover:text-white font-medium px-3 py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="text-sm bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold px-4 py-2 rounded-lg transition">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
            <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded shadow-sm" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
            <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-4 rounded shadow-sm" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-gray-400 py-6 text-center text-sm border-t border-slate-800">
        <p>&copy; {{ date('Y') }} PINJAMYUK. Sistem Informasi Peminjaman Peralatan Fotografi Berbasis Web.</p>
    </footer>

</body>
</html>
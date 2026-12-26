@extends('layouts.app')

@section('content')
<div class="space-y-8">
    
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white p-8 rounded-3xl shadow-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-2">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-400/10 text-amber-400 border border-amber-400/20 uppercase tracking-widest">
                <i class="fa-solid fa-camera-retro mr-2"></i> Portal Peminjam
            </div>
            <h1 class="text-3xl font-black tracking-tight text-white">Selamat Datang, {{ auth()->user()->name }}!</h1>
            <p class="text-sm text-gray-300 max-w-xl">
                Kelola status pemesanan alat fotografi, pantau riwayat penyewaan, dan jelajahi koleksi peralatan studio terbaik kami.
            </p>
        </div>
        <div>
            <a href="{{ route('catalog.index') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-6 py-3.5 rounded-xl text-sm transition shadow-lg shadow-amber-500/20 flex items-center">
                <i class="fa-solid fa-compass mr-2"></i> Lihat Katalog Alat
            </a>
        </div>
    </div>

    <!-- Statistik Ringkas / Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1: Booking Pending -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Booking Pending</p>
                <h3 class="text-2xl font-black text-amber-600">{{ $activeBookingsCount ?? 0 }}</h3>
                <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2.5 py-0.5 rounded-full">Menunggu persetujuan</span>
            </div>
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>

        <!-- Card 2: Peminjaman Aktif -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Peminjaman Aktif</p>
                <h3 class="text-2xl font-black text-blue-600">{{ $activeRentalsCount ?? 0 }}</h3>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2.5 py-0.5 rounded-full">Sedang disewa</span>
            </div>
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-camera"></i>
            </div>
        </div>

        <!-- Card 3: Denda Belum Lunas -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Denda Belum Lunas</p>
                <h3 class="text-lg font-black text-rose-600">Rp {{ number_format($unpaidFinesTotal ?? 0, 0, ',', '.') }}</h3>
                <span class="text-xs font-medium text-rose-600 bg-rose-50 px-2.5 py-0.5 rounded-full">Tagihan denda</span>
            </div>
            <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>

    <!-- Navigasi Cepat Peminjam -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Aksi & Riwayat Cepat</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Menu 1 -->
            <a href="{{ route('peminjam.bookings.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-amber-500 hover:shadow-md transition group">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-amber-100 text-amber-800 rounded-xl flex items-center justify-center text-lg group-hover:bg-amber-500 group-hover:text-white transition">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 group-hover:text-amber-600 transition">Daftar Booking Saya</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Cek status pengajuan pemesanan dan batalkan jika perlu.</p>
                    </div>
                </div>
            </a>

            <!-- Menu 2 -->
            <a href="{{ route('peminjam.rentals.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-blue-500 hover:shadow-md transition group">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-800 rounded-xl flex items-center justify-center text-lg group-hover:bg-blue-500 group-hover:text-white transition">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 group-hover:text-blue-600 transition">Riwayat Peminjaman & Denda</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Lihat riwayat alat yang dipinjam serta rincian denda.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

</div>
@endsection
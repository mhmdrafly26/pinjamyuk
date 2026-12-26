@extends('layouts.app')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white p-8 rounded-3xl shadow-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-2">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-400/10 text-amber-400 border border-amber-400/20 uppercase tracking-widest">
                <i class="fa-solid fa-gauge-high mr-2"></i> Panel Kontrol Admin
            </div>
            <h1 class="text-3xl font-black tracking-tight text-white">Selamat Datang, Admin!</h1>
            <p class="text-sm text-gray-300 max-w-xl">
                Pantau statistik inventaris, kelola persetujuan peminjaman, serta pastikan kelancaran operasional rental peralatan fotografi.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.items.index') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-5 py-3 rounded-xl text-sm transition shadow-lg shadow-amber-500/20 flex items-center">
                <i class="fa-solid fa-boxes-stacked mr-2"></i> Kelola Inventaris
            </a>
        </div>
    </div>

    <!-- Statistik Ringkasan / Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Alat</p>
                <h4 class="text-2xl font-black text-slate-900">{{ $totalItems ?? 0 }}</h4>
                <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Aktif terdata</span>
            </div>
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-camera"></i>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Booking Masuk</p>
                <h4 class="text-2xl font-black text-slate-900">{{ $activeBookingsCount ?? 0 }}</h4>
                <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Perlu tindakan</span>
            </div>
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Sedang Dipinjam</p>
                <h4 class="text-2xl font-black text-slate-900">{{ $activeRentalsCount ?? 0 }}</h4>
                <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">Dalam masa sewa</span>
            </div>
            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-handshake-angle"></i>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Pengguna</p>
                <h4 class="text-2xl font-black text-slate-900">{{ $totalUsers ?? 0 }}</h4>
                <span class="text-xs font-medium text-sky-600 bg-sky-50 px-2 py-0.5 rounded-full">Peminjam terdaftar</span>
            </div>
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Navigasi Cepat Admin (Aksi Utama) -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Aksi & Manajemen Cepat</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Menu 1 -->
            <a href="{{ route('admin.bookings.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-amber-500 hover:shadow-md transition group">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-amber-100 text-amber-800 rounded-xl flex items-center justify-center text-lg group-hover:bg-amber-500 group-hover:text-white transition">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 group-hover:text-amber-600 transition">Manajemen Booking</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Setujui atau tolak permintaan booking peminjam.</p>
                    </div>
                </div>
            </a>

            <!-- Menu 2 -->
            <a href="{{ route('admin.rentals.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-blue-500 hover:shadow-md transition group">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-800 rounded-xl flex items-center justify-center text-lg group-hover:bg-blue-500 group-hover:text-white transition">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 group-hover:text-blue-600 transition">Transaksi & Pengembalian</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Proses serah terima, pengembalian, dan denda.</p>
                    </div>
                </div>
            </a>

            <!-- Menu 3 -->
            <a href="{{ route('admin.categories.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:border-purple-500 hover:shadow-md transition group">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-purple-100 text-purple-800 rounded-xl flex items-center justify-center text-lg group-hover:bg-purple-500 group-hover:text-white transition">
                        <i class="fa-solid fa-list-tree"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 group-hover:text-purple-600 transition">Kelola Kategori</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Atur kategori master peralatan fotografi.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

</div>
@endsection
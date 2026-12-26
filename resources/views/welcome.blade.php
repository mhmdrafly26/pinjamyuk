@extends('layouts.app')

@section('content')
<div class="space-y-16 pb-12">

    <!-- Hero Section -->
    <div class="relative bg-slate-900 rounded-3xl overflow-hidden shadow-xl text-white px-6 py-16 md:py-24 md:px-16 flex flex-col items-center text-center">
        <!-- Background Glow Accent -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-amber-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-3xl space-y-6">
            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-400/10 text-amber-400 border border-amber-400/20 uppercase tracking-widest">
                <i class="fa-solid fa-camera-retro mr-2"></i> Solusi Rental Fotografi Terpercaya
            </span>
            <h1 class="text-4xl md:text-6xl font-black tracking-tight leading-tight text-white">
                Sewa Kamera & Alat Studio Jadi Lebih <span class="text-amber-400">Mudah & Aman</span>
            </h1>
            <p class="text-base md:text-lg text-gray-300 leading-relaxed">
                PINJAMYUK menyediakan berbagai peralatan fotografi dan videografi profesional berstandar tinggi—mulai dari kamera mirrorless, lensa premium, hingga perlengkapan lighting lengkap untuk kebutuhan kreator.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4 pt-4">
                <a href="{{ route('catalog.index') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-8 py-3.5 rounded-xl text-sm transition shadow-lg shadow-amber-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-compass mr-2"></i> Jelajahi Katalog
                </a>
                @guest
                    <a href="{{ route('register') }}" class="bg-slate-800 hover:bg-slate-700 text-white font-semibold px-8 py-3.5 rounded-xl text-sm border border-slate-700 transition flex items-center justify-center">
                        Daftar Akun Baru
                    </a>
                @endguest
            </div>
        </div>
    </div>

    <!-- Keunggulan / Fitur Utama -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Aset Terjamin & Berkualitas</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Seluruh peralatan dirawat secara berkala, dikurasi ketat, dan siap pakai untuk mendukung proyek komersial maupun pribadi Anda.
            </p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Booking Cepat & Transparan</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Sistem peminjaman berbasis online yang efisien. Cek ketersediaan alat secara real-time, ajukan booking, dan pantau status persetujuan dengan mudah.
            </p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-headset"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Dukungan & Layanan Ramah</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Tim admin profesional siap membantu proses pengambilan, pengecekan kondisi alat (*handover*), hingga pengembalian barang tepat waktu.
            </p>
        </div>
    </div>

<!-- Section Kategori Pilihan / Highlight -->
    <div class="bg-white rounded-3xl p-8 md:p-12 border border-gray-100 shadow-sm space-y-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <span class="text-xs font-bold text-amber-600 uppercase tracking-wider">Koleksi Alat</span>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">Peralatan Fotografi Unggulan</h2>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-amber-600 hover:text-amber-700 flex items-center">
                Lihat Seluruh Katalog <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>

        <!-- Grid Item Dinamis dari Database -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($featuredItems as $item)
                <a href="{{ route('catalog.show', $item->id) }}" class="group bg-gray-50 border border-gray-100 rounded-2xl p-4 flex flex-col justify-between space-y-3 hover:shadow-md hover:border-amber-200 transition">
                    <div class="space-y-3">
                        <!-- Gambar Alat -->
                        <div class="h-44 bg-slate-200 rounded-xl overflow-hidden flex items-center justify-center text-gray-400 relative">
                            @if ($item->photo)
                                <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @elseif ($item->photos && $item->photos->count() > 0)
                                <img src="{{ asset('storage/' . $item->photos->first()->photo_path) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <i class="fa-solid fa-camera text-3xl"></i>
                            @endif

                            <!-- Badge Status -->
                            <span class="absolute top-2.5 right-2.5 text-[10px] font-bold uppercase px-2.5 py-1 rounded-full shadow-sm {{ $item->status === 'tersedia' ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-slate-950' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </div>

                        <!-- Kategori & Nama Barang -->
                        <div>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full">
                                {{ $item->category->name ?? 'Peralatan' }}
                            </span>
                            <h4 class="font-bold text-slate-900 text-sm mt-1.5 group-hover:text-amber-600 transition line-clamp-1">
                                {{ $item->name }}
                            </h4>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $item->brand }} {{ $item->model }}</p>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="pt-2 border-t border-gray-200/60 flex items-center justify-between text-xs font-semibold text-amber-600">
                        <span>Lihat Detail</span>
                        <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition"></i>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-10 text-sm text-gray-500 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                    Belum ada data peralatan di katalog saat ini.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Call to Action (CTA) Bawah -->
    <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-3xl p-8 md:p-12 text-slate-950 flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg">
        <div class="space-y-2 text-center md:text-left">
            <h2 class="text-2xl md:text-3xl font-black">Siap Mulai Sesi Pemotretan Anda?</h2>
            <p class="text-sm text-slate-900/80 font-medium">Daftar sekarang atau langsung pilih alat terbaik impian Anda di katalog.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('catalog.index') }}" class="bg-slate-950 hover:bg-slate-900 text-white font-bold px-6 py-3 rounded-xl text-sm transition shadow">
                Lihat Katalog Alat
            </a>
        </div>
    </div>

</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-4 sm:px-6 lg:px-8 space-y-12">
    
    <!-- Hero Section / Pengantar Utama -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="bg-amber-100 text-amber-800 text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full">Tentang Perusahaan</span>
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">Mendukung Setiap Kreativitas & Karya Visual Bersama PINJAMYUK</h1>
        <p class="text-base text-gray-600 leading-relaxed">
            PINJAMYUK adalah platform digital terpadu yang menyediakan layanan manajemen dan penyewaan peralatan fotografi profesional, dirancang untuk memudahkan kreator, fotografer, dan videografer dalam mengakses alat berkualitas tinggi dengan proses yang cepat dan transparan.
        </p>
    </div>

    <!-- Grid Fitur / Nilai Utama Perusahaan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-3">
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center font-bold text-lg">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Booking Cepat & Mudah</h3>
            <p class="text-sm text-gray-500 leading-relaxed">
                Sistem pemesanan online secara real-time dengan pengecekan ketersediaan jadwal otomatis untuk menghindari bentrok jadwal sewa.
            </p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-3">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center font-bold text-lg">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Alat Berkualitas & Terawat</h3>
            <p class="text-sm text-gray-500 leading-relaxed">
                Seluruh inventaris kamera, lensa, dan aksesoris dikelola secara ketat dengan standar pemeliharaan berkala demi kenyamanan peminjaman.
            </p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-3">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-lg">
                <i class="fa-solid fa-handshake"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Transparan & Terpercaya</h3>
            <p class="text-sm text-gray-500 leading-relaxed">
                Pencatatan status sewa, riwayat transaksi, hingga pengelolaan denda yang transparan dan adil bagi setiap pengguna.
            </p>
        </div>
    </div>

    <!-- Visi & Misi Korporat -->
    <div class="bg-slate-900 text-white rounded-3xl p-8 sm:p-12 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        <div class="space-y-4">
            <h2 class="text-2xl font-bold tracking-tight">Visi Kami</h2>
            <p class="text-slate-300 text-sm leading-relaxed">
                Menjadi platform rental dan manajemen alat fotografi nomor satu yang paling diandalkan dalam mendukung ekosistem industri kreatif di Indonesia.
            </p>
        </div>
        <div class="space-y-4">
            <h2 class="text-2xl font-bold tracking-tight">Misi Kami</h2>
            <ul class="text-slate-300 text-sm space-y-2 list-disc list-inside">
                <li>Menyediakan akses mudah terhadap perangkat fotografi berkualitas tinggi.</li>
                <li>Mengoptimalkan sistem operasional berbasis teknologi digital yang andal.</li>
                <li>Memberikan pelayanan terbaik dan solutif bagi seluruh mitra dan peminjam.</li>
            </ul>
        </div>
    </div>

</div>
@endsection
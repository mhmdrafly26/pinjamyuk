@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb / Tombol Kembali -->
    <div class="mb-6">
        <a href="{{ route('catalog.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-600 hover:text-amber-600 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden p-6 md:p-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
            
            <!-- Foto Produk Utama & Preview -->
            <div class="space-y-4">
                <div class="h-96 bg-slate-100 rounded-2xl overflow-hidden flex items-center justify-center border border-slate-200/60 shadow-inner relative group">
                    @if($item->photo)
                        <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <i class="fa-solid fa-camera text-6xl text-slate-300"></i>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="text-xs px-3 py-1.5 rounded-full font-bold uppercase tracking-wider backdrop-blur-md shadow-sm
                            {{ $item->status === 'tersedia' ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                            {{ $item->status }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Informasi Produk & Aksi Booking -->
            <div class="space-y-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-xs font-bold text-amber-600 uppercase tracking-wider bg-amber-50 px-3 py-1 rounded-full border border-amber-200/60">
                            {{ $item->category->name }} @if($item->subCategory) &bull; {{ $item->subCategory->name }} @endif
                        </span>
                    </div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $item->name }}</h1>
                    <p class="text-sm text-slate-400 font-mono mt-1">Kode Aset: <span class="font-semibold text-slate-600">{{ $item->asset_code }}</span></p>
                </div>

                <!-- Spesifikasi & Detail Ringkas -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 space-y-3 text-sm">
                    <div class="flex justify-between items-center py-1 border-b border-slate-200/60">
                        <span class="text-slate-500 font-medium">Merek / Model</span>
                        <span class="font-bold text-slate-900">{{ $item->brand }} {{ $item->model }}</span>
                    </div>
                    <div class="flex justify-between items-center py-1 border-b border-slate-200/60">
                        <span class="text-slate-500 font-medium">Golongan Nilai</span>
                        <span class="font-bold capitalize text-slate-900">Golongan {{ $item->value_tier }} <span class="text-xs font-normal text-slate-500">(Max durasi: {{ $item->value_tier === 'tinggi' ? '3' : '7' }} hari)</span></span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-slate-500 font-medium">Tarif Denda Keterlambatan</span>
                        <span class="font-bold text-rose-600">Rp {{ number_format($item->daily_fine_rate, 0, ',', '.') }} / hari</span>
                    </div>
                </div>

                @if($item->accessories_included)
                    <div class="space-y-1">
                        <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Kelengkapan Aksesori:</h4>
                        <p class="text-sm text-slate-600 bg-amber-50/50 p-3 rounded-xl border border-amber-100/60">{{ $item->accessories_included }}</p>
                    </div>
                @endif

                @if($item->specification)
                    <div class="space-y-1">
                        <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Spesifikasi Singkat:</h4>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $item->specification }}</p>
                    </div>
                @endif

                <!-- Form Booking / Tombol Pesan -->
                <div class="pt-2 border-t border-slate-100">
                    @auth
                        @if(auth()->user()->role === 'peminjam')
                            @if($item->status === 'tersedia')
                                <form action="{{ route('peminjam.bookings.store') }}" method="POST" class="space-y-4 bg-slate-900 p-6 rounded-2xl shadow-lg text-white">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <div class="flex items-center justify-between">
                                        <h3 class="font-bold text-base text-amber-400">Formulir Pengajuan Booking</h3>
                                        <i class="fa-solid fa-calendar-days text-amber-400"></i>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-medium text-slate-300 mb-1">Tanggal Mulai</label>
                                            <input type="date" name="start_date" min="{{ date('Y-m-d') }}" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white focus:ring-2 focus:ring-amber-400 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-300 mb-1">Tanggal Selesai</label>
                                            <input type="date" name="end_date" min="{{ date('Y-m-d') }}" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white focus:ring-2 focus:ring-amber-400 focus:outline-none">
                                        </div>
                                    </div>
                                    <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold py-3 rounded-xl text-sm transition shadow-md">Ajukan Booking Sekarang</button>
                                </form>
                            @else
                                <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-2xl text-sm text-center font-semibold flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-triangle-exclamation"></i> Barang sedang tidak tersedia untuk dipesan.
                                </div>
                            @endif
                        @else
                            <div class="bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-2xl text-sm text-center font-medium">
                                Akun Administrator tidak dapat melakukan booking barang. Gunakan akun peminjam.
                            </div>
                        @endif
                    @else
                        <div class="bg-slate-50 border border-slate-200 p-6 rounded-2xl text-center space-y-3">
                            <p class="text-sm text-slate-600">Anda harus masuk terlebih dahulu untuk melakukan pemesanan alat.</p>
                            <a href="{{ route('login') }}" class="inline-block bg-slate-900 text-white text-sm font-bold px-6 py-3 rounded-xl hover:bg-slate-800 transition shadow-md">Masuk ke Akun</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
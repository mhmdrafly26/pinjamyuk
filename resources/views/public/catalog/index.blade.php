@extends('layouts.app')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header & Search Section -->
    <div class="relative overflow-hidden bg-gradient-to-r from-slate-900 via-slate-800 to-amber-950 p-8 rounded-2xl shadow-xl text-white flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="relative z-10 space-y-2">
            <span class="bg-amber-500/20 text-amber-400 text-xs font-semibold px-3 py-1 rounded-full border border-amber-500/30 uppercase tracking-widest">Pusat Sewa Alat</span>
            <h1 class="text-3xl font-extrabold tracking-tight">Katalog Peralatan Fotografi</h1>
            <p class="text-slate-300 text-sm max-w-xl">Temukan kamera, lensa profesional, iPhone, dan stabilizer terbaik dengan kondisi prima untuk mendukung proyek kreatif Anda.</p>
        </div>
        <form method="GET" action="{{ route('catalog.index') }}" class="relative z-10 flex w-full md:w-auto gap-2 bg-white/10 p-1.5 rounded-xl backdrop-blur-md border border-white/20">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau merek..." class="bg-transparent text-white placeholder-slate-400 border-none px-4 py-2 text-sm focus:outline-none w-full md:w-64">
            <button type="submit" class="bg-amber-500 text-slate-950 px-5 py-2 rounded-lg text-sm font-bold hover:bg-amber-400 transition shadow-md">Cari</button>
        </form>
    </div>

    <!-- Layout Grid & Sidebar Kategori -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Sidebar Kategori dengan Thumbnail Gambar Produk -->
        <div class="space-y-4">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 space-y-4 sticky top-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-slate-900 text-base">Kategori Pilihan</h3>
                    <i class="fa-solid fa-filter text-slate-400 text-sm"></i>
                </div>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('catalog.index') }}" class="flex items-center justify-between p-2 rounded-xl transition {{ request('category') ? 'text-slate-600 hover:bg-slate-50' : 'bg-amber-50 text-amber-800 font-semibold border border-amber-200/60' }}">
                            <span class="text-sm">Semua Kategori</span>
                        </a>
                    </li>
                    @foreach($categories as $cat)
                        @php
                            // Mengambil salah satu foto item pada kategori ini sebagai thumbnail
                            $sampleItem = $cat->items()->whereNotNull('photo')->first();
                        @endphp
                        <li>
                            <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" 
                               class="group flex items-center justify-between p-2.5 rounded-xl transition {{ request('category') === $cat->slug ? 'bg-amber-50 text-amber-800 font-semibold border border-amber-200/60 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <div class="flex items-center gap-3">
                                    <!-- Thumbnail Kategori dari Gambar Produk -->
                                    <div class="w-10 h-10 rounded-lg bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-200">
                                        @if($sampleItem && $sampleItem->photo)
                                            <img src="{{ asset('storage/' . $sampleItem->photo) }}" alt="{{ $cat->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                <i class="fa-solid fa-camera text-xs"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <span class="text-sm">{{ $cat->name }}</span>
                                </div>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 group-hover:bg-slate-200 transition">
                                    {{ $cat->items_count }}
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Daftar Produk Grid -->
        <div class="lg:col-span-3 space-y-6">
            @if($items->isEmpty())
                <div class="bg-white p-16 text-center rounded-2xl shadow-sm border border-slate-100 space-y-3">
                    <div class="w-16 h-16 bg-amber-50 text-amber-600 rounded-full flex items-center justify-center mx-auto text-2xl">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Peralatan Tidak Ditemukan</h3>
                    <p class="text-slate-500 text-sm max-w-sm mx-auto">Belum ada peralatan fotografi yang tersedia pada kategori atau kata kunci pencarian ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($items as $item)
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col justify-between hover:shadow-xl hover:-translate-y-1 transition duration-300">
                            <div>
                                <div class="h-52 bg-slate-100 relative overflow-hidden flex items-center justify-center group">
                                    @if($item->photo)
                                        <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @else
                                        <i class="fa-solid fa-camera text-4xl text-slate-300"></i>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/40 via-transparent to-transparent opacity-60"></div>
                                    <span class="absolute top-3 right-3 text-[11px] px-3 py-1 rounded-full font-bold uppercase tracking-wider backdrop-blur-md shadow-sm
                                        {{ $item->status === 'tersedia' ? 'bg-emerald-500/90 text-white' : 'bg-rose-500/90 text-white' }}">
                                        {{ $item->status }}
                                    </span>
                                </div>
                                <div class="p-5 space-y-2">
                                    <span class="text-[11px] font-bold text-amber-600 uppercase tracking-wider bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200/50 inline-block">{{ $item->category->name }}</span>
                                    <h3 class="font-bold text-slate-900 text-base line-clamp-1 hover:text-amber-600 transition">{{ $item->name }}</h3>
                                    <p class="text-xs text-slate-400 font-mono">Kode: <span class="font-semibold text-slate-600">{{ $item->asset_code }}</span></p>
                                </div>
                            </div>
                            <div class="p-5 pt-0 flex items-center justify-between border-t border-slate-50 mt-2">
                                <div class="text-[11px] text-slate-500">
                                    Denda: <span class="font-bold text-slate-900">Rp {{ number_format($item->daily_fine_rate, 0, ',', '.') }}</span><span class="text-[10px]">/hr</span>
                                </div>
                                <a href="{{ route('catalog.show', $item->id) }}" class="bg-slate-900 hover:bg-amber-500 hover:text-slate-950 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-sm">
                                    Detail <i class="fa-solid fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
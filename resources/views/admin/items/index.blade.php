@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center bg-white p-6 rounded-2xl shadow-sm border border-gray-100 gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Kelola Peralatan Fotografi</h1>
            <p class="text-sm text-gray-500 mt-1">Daftar seluruh inventaris aset kamera, lensa, dan studio lighting yang tersedia.</p>
        </div>
        <a href="{{ route('admin.items.create') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-5 py-2.5 rounded-xl text-sm transition shadow-lg shadow-amber-500/20 flex items-center">
            <i class="fa-solid fa-plus mr-2"></i> Tambah Barang Baru
        </a>
    </div>

    <!-- Filter & Search Section -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
        <form action="{{ route('admin.items.index') }}" method="GET" class="w-full flex gap-3">
            <div class="relative flex-grow">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang, kode aset, atau nomor seri..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold px-5 py-2 rounded-xl text-sm transition">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.items.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2 rounded-xl text-sm transition flex items-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 uppercase text-[11px] font-bold tracking-wider">
                        <th class="p-4">Foto</th>
                        <th class="p-4">Kode Aset & SN</th>
                        <th class="p-4">Nama & Brand</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Golongan & Denda</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-gray-50/50 transition">
                            <!-- Foto Thumbnail -->
                            <td class="p-4">
                                @if($item->photo)
                                    <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="w-12 h-12 object-cover rounded-xl border border-gray-200">
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded-xl border border-gray-200 flex items-center justify-center text-gray-400 text-xs">
                                        <i class="fa-solid fa-camera"></i>
                                    </div>
                                @endif
                            </td>

                            <!-- Kode Aset & Serial Number -->
                            <td class="p-4">
                                <span class="font-mono font-bold text-slate-900 bg-gray-100 px-2 py-1 rounded-lg text-xs">{{ $item->asset_code }}</span>
                                <p class="text-xs text-gray-400 font-mono mt-1">SN: {{ $item->serial_number }}</p>
                            </td>

                            <!-- Nama & Brand -->
                            <td class="p-4">
                                <h4 class="font-bold text-slate-900">{{ $item->name }}</h4>
                                <p class="text-xs text-gray-500 font-medium">{{ $item->brand }} &bull; {{ $item->model }}</p>
                            </td>

                            <!-- Kategori -->
                            <td class="p-4 text-gray-600 font-medium text-xs">
                                <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full font-semibold">{{ $item->category->name ?? '-' }}</span>
                            </td>

                            <!-- Status -->
                            <td class="p-4">
                                @php
                                    $statusColors = [
                                        'tersedia' => 'bg-emerald-100 text-emerald-800',
                                        'dipinjam' => 'bg-blue-100 text-blue-800',
                                        'maintenance' => 'bg-amber-100 text-amber-800',
                                        'rusak' => 'bg-rose-100 text-rose-800',
                                    ];
                                    $badgeColor = $statusColors[$item->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $badgeColor }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <!-- Golongan & Denda -->
                            <td class="p-4 text-gray-600 text-xs">
                                <span class="font-bold uppercase text-slate-900">Gol. {{ $item->value_tier }}</span>
                                <p class="text-gray-500 mt-0.5">Denda: Rp {{ number_format($item->daily_fine_rate, 0, ',', '.') }}/hr</p>
                            </td>

                            <!-- Aksi -->
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('admin.items.show', $item->id) }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition text-xs" title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.items.edit', $item->id) }}" class="p-2 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-xl transition text-xs font-semibold" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl transition text-xs" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center text-gray-400">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
                                    <p class="text-sm font-semibold text-gray-500">Belum ada data barang inventaris yang ditemukan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-gray-100">
            {{ $items->links() }}
        </div>
    </div>
</div>
@endsection
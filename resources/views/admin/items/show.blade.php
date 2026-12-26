@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $item->name }}</h1>
            <p class="text-sm text-gray-500 font-mono mt-0.5">Kode Aset: {{ $item->asset_code }} | SN: {{ $item->serial_number }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.items.edit', $item->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm transition">Edit</a>
            <a href="{{ route('admin.items.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold px-4 py-2 rounded-lg text-sm transition">Kembali</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 md:col-span-1">
            @if($item->photo)
                <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="w-full h-48 object-cover rounded-lg border mb-4">
            @else
                <div class="w-full h-48 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 mb-4 text-xs font-semibold">Tidak ada foto</div>
            @endif
            <div class="space-y-2 text-sm">
                <p><span class="font-bold text-gray-500">Kategori:</span> {{ $item->category->name ?? '-' }}</p>
                <p><span class="font-bold text-gray-500">Sub Kategori:</span> {{ $item->subCategory->name ?? '-' }}</p>
                <p><span class="font-bold text-gray-500">Golongan Nilai:</span> <span class="uppercase font-bold text-amber-600">Gol. {{ $item->value_tier }}</span></p>
                <p><span class="font-bold text-gray-500">Denda Harian:</span> Rp {{ number_format($item->daily_fine_rate, 0, ',', '.') }}</p>
                <p><span class="font-bold text-gray-500">Status:</span> 
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase {{ $item->status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $item->status }}
                    </span>
                </p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 md:col-span-2 space-y-4">
            <h3 class="font-bold text-slate-900 border-b pb-2">Spesifikasi & Keterangan</h3>
            <p class="text-sm text-gray-600 whitespace-pre-line">{{ $item->specifications ?? 'Tidak ada spesifikasi khusus.' }}</p>

            <h3 class="font-bold text-slate-900 border-b pb-2 pt-4">Riwayat Peminjaman Aktif / Terakhir</h3>
            <div class="text-sm text-gray-500">
                @forelse($item->rentals as $rental)
                    <div class="p-3 bg-gray-50 rounded-lg mb-2 flex justify-between items-center">
                        <div>
                            <p class="font-semibold text-slate-900">Peminjam: {{ $rental->user->name ?? '-' }}</p>
                            <p class="text-xs">Status: <span class="uppercase font-bold">{{ $rental->status }}</span></p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400">Belum ada riwayat peminjaman untuk barang ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
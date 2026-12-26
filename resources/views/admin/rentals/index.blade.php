@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Transaksi Peminjaman & Pengembalian</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola serah terima alat, pengembalian unit, dan pemantauan denda.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-gray-600 hover:text-slate-900 bg-gray-50 hover:bg-gray-100 px-3 py-2 rounded-xl transition">
            &larr; Dashboard Admin
        </a>
    </div>

    <!-- Filter Tab Status -->
    <div class="flex gap-2 border-b border-gray-100 pb-4">
        <a href="{{ route('admin.rentals.index', ['status' => 'dipinjam']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request('status', 'dipinjam') === 'dipinjam' ? 'bg-amber-500 text-slate-950 shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Sedang Dipinjam
        </a>
        <a href="{{ route('admin.rentals.index', ['status' => 'dikembalikan']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'dikembalikan' ? 'bg-amber-500 text-slate-950 shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Dikembalikan
        </a>
        <a href="{{ route('admin.rentals.index', ['status' => 'terlambat']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'terlambat' ? 'bg-amber-500 text-slate-950 shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Terlambat
        </a>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 uppercase text-[11px] font-bold tracking-wider">
                        <th class="p-4">Peminjam</th>
                        <th class="p-4">Barang</th>
                        <th class="p-4">Jadwal Sewa</th>
                        <th class="p-4">Status Transaksi</th>
                        <th class="p-4 text-center">Aksi / Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($rentals as $rental)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4">
                                <span class="font-bold text-slate-900">{{ $rental->user->name ?? 'User' }}</span>
                                <p class="text-xs text-gray-500">{{ $rental->user->email ?? '-' }}</p>
                            </td>
                            <td class="p-4">
                                <span class="font-semibold text-slate-900">{{ $rental->booking->item->name ?? '-' }}</span>
                                <p class="text-xs font-mono text-gray-400">Kode: {{ $rental->booking->item->asset_code ?? '-' }}</p>
                            </td>
                            <td class="p-4 text-xs text-gray-600">
                                <p><span class="font-semibold">Mulai:</span> {{ $rental->booking->start_date ?? '-' }}</p>
                                <p><span class="font-semibold">Batas:</span> {{ $rental->booking->end_date ?? '-' }}</p>
                            </td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $rental->status === 'dikembalikan' ? 'bg-emerald-100 text-emerald-800' : ($rental->status === 'terlambat' ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ ucfirst($rental->status ?? 'Aktif') }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                @if($rental->status === 'dipinjam')
                                    <div class="flex flex-col sm:flex-row items-center justify-center gap-2">
                                        <!-- Form Pengembalian Alat -->
                                        <form action="{{ route('admin.rentals.return', $rental->id) }}" method="POST" class="inline-flex items-center gap-2" onsubmit="return confirm('Proses pengembalian barang ini?')">
                                            @csrf
                                            <select name="final_condition" required class="text-xs bg-gray-50 border border-gray-200 rounded-xl px-2.5 py-2 focus:ring-2 focus:ring-amber-500 focus:outline-none">
                                                <option value="baik">Kondisi: Baik</option>
                                                <option value="perlu_perawatan">Kondisi: Perlu Perawatan</option>
                                                <option value="rusak">Kondisi: Rusak</option>
                                            </select>
                                            
                                            <input type="hidden" name="final_condition_notes" value="Dikembalikan normal melalui panel admin.">

                                            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-3 py-2 rounded-xl text-xs transition shadow-sm">
                                                Proses Pengembalian
                                            </button>
                                        </form>

                                        <!-- Tombol Ubah Status ke Terlambat secara Manual -->
                                        <form action="{{ route('admin.rentals.mark_late', $rental->id) }}" method="POST" class="inline" onsubmit="return confirm('Tandai transaksi ini sebagai terlambat?')">
                                            @csrf
                                            <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold px-3 py-2 rounded-xl text-xs transition">
                                                Terlambat
                                            </button>
                                        </form>
                                    </div>
                                @elseif($rental->status === 'terlambat')
                                    <!-- Form Pengembalian untuk Item yang Berstatus Terlambat -->
                                    <form action="{{ route('admin.rentals.return', $rental->id) }}" method="POST" class="inline-flex items-center justify-center gap-2" onsubmit="return confirm('Proses pengembalian barang terlambat ini?')">
                                        @csrf
                                        <select name="final_condition" required class="text-xs bg-gray-50 border border-gray-200 rounded-xl px-2.5 py-2 focus:ring-2 focus:ring-amber-500 focus:outline-none">
                                            <option value="baik">Kondisi: Baik</option>
                                            <option value="perlu_perawatan">Kondisi: Perlu Perawatan</option>
                                            <option value="rusak">Kondisi: Rusak</option>
                                        </select>
                                        
                                        <input type="hidden" name="final_condition_notes" value="Dikembalikan dalam status terlambat.">

                                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-3 py-2 rounded-xl text-xs transition shadow-sm">
                                            Proses Pengembalian & Denda
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-emerald-600 font-semibold px-3 py-1 bg-emerald-50 rounded-lg">
                                        Selesai / Dikembalikan
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-gray-400">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <i class="fa-solid fa-folder-open text-4xl text-gray-300"></i>
                                    <p class="text-sm font-semibold text-gray-500">Tidak ada data transaksi rental untuk status ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(isset($rentals) && method_exists($rentals, 'links'))
            <div class="p-4 border-t border-gray-100">
                {{ $rentals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
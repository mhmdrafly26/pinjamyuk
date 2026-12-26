@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Persetujuan Booking Peminjam</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola dan tinjau permintaan peminjaman alat dari para peminjam.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-gray-600 hover:text-slate-900 bg-gray-50 hover:bg-gray-100 px-3 py-2 rounded-xl transition">
            &larr; Dashboard Admin
        </a>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 uppercase text-[11px] font-bold tracking-wider">
                        <th class="p-4">ID / Peminjam</th>
                        <th class="p-4">Barang Dipinjam</th>
                        <th class="p-4">Jadwal Sewa</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4">
                                <span class="font-bold text-slate-900">#{{ $booking->id }}</span>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $booking->user->name ?? 'User' }}</p>
                            </td>
                            <td class="p-4">
                                <span class="font-semibold text-slate-900">{{ $booking->item->name ?? '-' }}</span>
                                <p class="text-xs font-mono text-gray-400">Kode: {{ $booking->item->asset_code ?? '-' }}</p>
                            </td>
                            <td class="p-4 text-xs text-gray-600">
                                <p><span class="font-semibold">Mulai:</span> {{ $booking->start_date }}</p>
                                <p><span class="font-semibold">Selesai:</span> {{ $booking->end_date }}</p>
                            </td>
                            <td class="p-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-800',
                                        'approved' => 'bg-emerald-100 text-emerald-800',
                                        'rejected' => 'bg-rose-100 text-rose-800',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                @if($booking->status === 'pending')
                                    <div class="flex items-center justify-center space-x-2">
                                        <!-- Tombol Setujui -->
                                        <form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-3 py-1.5 rounded-xl text-xs transition shadow-sm">
                                                Setujui
                                            </button>
                                        </form>
                                        <!-- Tombol Tolak -->
                                        <form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST" class="inline" onsubmit="return confirm('Tolak booking ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white font-bold px-3 py-1.5 rounded-xl text-xs transition shadow-sm">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400 font-medium italic">Selesai Ditinjau</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-gray-400">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <i class="fa-solid fa-calendar-xmark text-4xl text-gray-300"></i>
                                    <p class="text-sm font-semibold text-gray-500">Belum ada permintaan booking saat ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(isset($bookings) && method_exists($bookings, 'links'))
            <div class="p-4 border-t border-gray-100">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
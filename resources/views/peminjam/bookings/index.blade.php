@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Alert Pesan Sukses / Gagal -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-xl text-sm shadow-sm flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-xl text-sm shadow-sm flex items-center justify-between">
            <span>{{ session('error') }}</span>
        </div>
    @endif
    <!-- End of Alert -->

    <div class="flex justify-between items-center bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Booking Saya</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau status pengajuan pemesanan peralatan fotografi Anda.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold px-4 py-2 rounded-lg text-sm transition">Buat Booking Baru</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b text-gray-600 uppercase text-xs tracking-wider">
                        <th class="p-4">Kode Booking</th>
                        <th class="p-4">Barang</th>
                        <th class="p-4">Durasi Tanggal</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-4 font-mono font-medium text-slate-900">{{ $booking->booking_code }}</td>
                            <td class="p-4">
                                <div class="font-bold text-slate-900">{{ $booking->item->name }}</div>
                                <div class="text-xs text-gray-500">Kategori: {{ $booking->item->category->name }}</div>
                            </td>
                            <td class="p-4 text-gray-600">
                                {{ date('d M Y', strtotime($booking->start_date)) }} s/d {{ date('d M Y', strtotime($booking->end_date)) }}
                            </td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase
                                    @if($booking->status === 'pending') bg-amber-100 text-amber-800
                                    @elseif($booking->status === 'approved') bg-emerald-100 text-emerald-800
                                    @elseif($booking->status === 'rejected') bg-rose-100 text-rose-800
                                    @elseif($booking->status === 'cancelled') bg-gray-100 text-gray-700
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ $booking->status }}
                                </span>
                                @if($booking->status === 'rejected' && $booking->rejection_reason)
                                    <p class="text-xs text-rose-600 mt-1">Alasan: {{ $booking->rejection_reason }}</p>
                                @endif
                            </td>
                            
                            <!-- BAGIAN TOMBOL AKSI (DETAIL & BATALKAN) -->
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Detail / View -->
                                    <a href="{{ route('peminjam.bookings.show', $booking->id) }}" class="bg-blue-50 hover:bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg text-xs font-semibold transition" title="Lihat Detail">
                                        <i class="fa-solid fa-eye"></i> Detail
                                    </a>

                                    <!-- Tombol Batalkan (Jika status pending) -->
                                    @if($booking->status === 'pending')
                                        <form action="{{ route('peminjam.bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 px-3 py-1.5 rounded-lg text-xs font-semibold transition">Batalkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            <!-- SELESAI BAGIAN AKSI -->

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">Belum ada riwayat booking yang diajukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">
            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection
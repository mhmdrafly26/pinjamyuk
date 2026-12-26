@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Detail Booking</h1>
            <p class="text-xs font-mono text-gray-500 mt-1">Kode: {{ $booking->booking_code }}</p>
        </div>
        <a href="{{ route('peminjam.bookings.index') }}" class="text-xs font-semibold text-gray-600 hover:text-slate-900 bg-gray-50 hover:bg-gray-100 px-4 py-2 rounded-xl transition">
            &larr; Kembali
        </a>
    </div>

    <!-- Informasi Detail -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-gray-100">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Nama Alat</p>
                <h3 class="text-lg font-bold text-slate-900 mt-1">{{ $booking->item->name ?? '-' }}</h3>
                <p class="text-xs text-gray-500">Kategori: {{ $booking->item->category->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Status Pengajuan</p>
                <div class="mt-1">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                        @if($booking->status === 'pending') bg-amber-100 text-amber-800
                        @elseif($booking->status === 'approved') bg-emerald-100 text-emerald-800
                        @elseif($booking->status === 'rejected') bg-rose-100 text-rose-800
                        @else bg-gray-100 text-gray-700 @endif">
                        {{ $booking->status }}
                    </span>
                </div>
                @if($booking->status === 'rejected' && $booking->rejection_reason)
                    <p class="text-xs text-rose-600 mt-2"><span class="font-semibold">Alasan Penolakan:</span> {{ $booking->rejection_reason }}</p>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Jadwal Sewa (Mulai)</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">{{ date('d M Y', strtotime($booking->start_date)) }}</p>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Jadwal Selesai (Batas)</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">{{ date('d M Y', strtotime($booking->end_date)) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Riwayat Peminjaman Aktif & Selesai -->
    <div class="space-y-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Riwayat Peminjaman & Pengembalian</h1>
            <p class="text-sm text-gray-500 mt-1">Daftar peralatan yang sedang atau pernah Anda pinjam.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b text-gray-600 uppercase text-xs tracking-wider">
                            <th class="p-4">Kode Transaksi</th>
                            <th class="p-4">Barang</th>
                            <th class="p-4">Jatuh Tempo</th>
                            <th class="p-4">Status Peminjaman</th>
                            <th class="p-4">Kondisi Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($rentals as $rental)
                            <tr class="hover:bg-gray-50/50">
                                <td class="p-4 font-mono font-medium text-slate-900">{{ $rental->rental_code }}</td>
                                <td class="p-4">
                                    <div class="font-bold text-slate-900">{{ $rental->item->name }}</div>
                                    <div class="text-xs text-gray-500 font-mono">Aset: {{ $rental->item->asset_code }}</div>
                                </td>
                                <td class="p-4 text-gray-600">{{ date('d M Y', strtotime($rental->due_date)) }}</td>
                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase
                                        @if($rental->status === 'dipinjam') bg-amber-100 text-amber-800
                                        @else bg-emerald-100 text-emerald-800 @endif">
                                        {{ $rental->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-gray-600 text-xs">
                                    @if($rental->returnRecord)
                                        <span class="font-semibold uppercase text-slate-900">{{ $rental->returnRecord->final_condition }}</span>
                                        @if($rental->returnRecord->total_fine > 0)
                                            <span class="block text-rose-600 mt-0.5">Denda: Rp {{ number_format($rental->returnRecord->total_fine, 0, ',', '.') }}</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">Masih dipinjam</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-500">Belum ada riwayat transaksi peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t">
                {{ $rentals->links() }}
            </div>
        </div>
    </div>

    <!-- Riwayat Denda -->
    <div class="space-y-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Rincian Denda Keterlambatan</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar denda terkait keterlambatan pengembalian barang.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b text-gray-600 uppercase text-xs tracking-wider">
                            <th class="p-4">Barang</th>
                            <th class="p-4">Nominal Denda</th>
                            <th class="p-4">Status Pembayaran</th>
                            <th class="p-4">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($fines as $fine)
                            <tr class="hover:bg-gray-50/50">
                                <td class="p-4 font-bold text-slate-900">
                                    {{ $fine->returnRecord->rental->item->name ?? '-' }}
                                </td>
                                <td class="p-4 font-semibold text-rose-600">
                                    Rp {{ number_format($fine->amount, 0, ',', '.') }}
                                </td>
                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase
                                        {{ $fine->payment_status === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ str_replace('_', ' ', $fine->payment_status) }}
                                    </span>
                                </td>
                                <td class="p-4 text-gray-600 text-xs">
                                    {{ $fine->payment_notes ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-gray-500">Tidak ada catatan denda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
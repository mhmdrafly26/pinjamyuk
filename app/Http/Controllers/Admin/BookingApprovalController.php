<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingApprovalController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'item.category'])->latest()->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function approve(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($booking) {
            // 1. Update status booking menjadi approved
            $booking->update(['status' => 'approved']);

            // 2. Buat data rental baru agar tercatat di tabel rentals (Sedang Dipinjam)
            Rental::create([
                'rental_code' => 'RNT-' . strtoupper(uniqid()),
                'booking_id' => $booking->id,
                'item_id' => $booking->item_id,
                'user_id' => $booking->user_id,
                'handover_date' => now(),
                'due_date' => $booking->end_date,
                'status' => 'dipinjam',
            ]);

            // 3. Update status item/barang menjadi dipinjam
            if ($booking->item) {
                $booking->item->update(['status' => 'dipinjam']);
            }
        });

        return back()->with('success', 'Booking berhasil disetujui dan masuk ke daftar peminjaman aktif.');
    }

    public function reject(Request $request, Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:255'],
        ]);

        $booking->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Booking berhasil ditolak.');
    }
}
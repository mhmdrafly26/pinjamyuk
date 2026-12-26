<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peminjam\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Item;
use App\Models\Rental;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Http\Request; // Pastikan menggunakan Illuminate\Http\Request
use Illuminate\Support\Facades\Auth; // <-- Tambahkan import ini di atas
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        // Gunakan Auth::id() menggantikan auth()->id() untuk menghindari peringatan editor
        $bookings = Booking::with(['item.category'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('peminjam.bookings.index', compact('bookings'));
    }

    public function store(StoreBookingRequest $request)
    {
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $duration = $startDate->diffInDays($endDate) + 1;

        // Ambil data item dengan lock untuk mencegah race condition
        $item = DB::transaction(function () use ($request, $startDate, $endDate, $duration) {
            $item = Item::where('id', $request->item_id)->lockForUpdate()->firstOrFail();

            if ($item->status === 'maintenance' || $item->status === 'rusak') {
                abort(422, 'Barang sedang dalam pemeliharaan atau rusak dan tidak dapat dipesan.');
            }

            // Validasi durasi maksimal berdasarkan golongan nilai barang
            $maxDaysSetting = SystemSetting::where('key', 'max_duration_' . $item->value_tier)->value('value') ?? 7;
            if ($duration > (int)$maxDaysSetting) {
                abort(422, "Durasi peminjaman melebihi batas maksimal untuk barang golongan ini ({$maxDaysSetting} hari).");
            }

            // Validasi Double Booking (Cek apakah rentang tanggal bertabrakan dengan booking approved atau rental aktif)
            $isConflicting = Booking::where('item_id', $item->id)
                ->where('status', 'approved')
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('start_date', [$startDate, $endDate])
                          ->orWhereBetween('end_date', [$startDate, $endDate])
                          ->orWhere(function ($q) use ($startDate, $endDate) {
                              $q->where('start_date', '<=', $startDate)
                                ->where('end_date', '>=', $endDate);
                          });
                })->exists();

            if ($isConflicting) {
                abort(422, 'Maaf, barang sudah dipesan/dipinjam pada rentang tanggal tersebut.');
            }

            return $item;
        });

        // Buat kode booking unik
        $bookingCode = 'BK-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'pending',
        ]);

        return redirect()->route('peminjam.bookings.index')->with('success', 'Booking berhasil diajukan dan menunggu persetujuan admin.');
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking yang sudah disetujui atau ditolak tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
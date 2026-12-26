<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Rental;
use App\Models\ReturnRecord;
use App\Models\Fine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        // Status diambil langsung dari query string tab (dipinjam, dikembalikan, terlambat)
        $status = $request->get('status', 'dipinjam'); 
        
        $rentals = Rental::with(['user', 'item.category', 'booking', 'returnRecord.fine'])
            ->where('status', $status) // Murni membaca berdasarkan kolom status di database
            ->latest()
            ->paginate(15);

        return view('admin.rentals.index', compact('rentals', 'status'));
    }

    public function storeHandover(Request $request, Booking $booking)
    {
        if ($booking->status !== 'approved') {
            return back()->with('error', 'Booking harus disetujui terlebih dahulu sebelum diserahterimakan.');
        }

        $request->validate([
            'initial_condition_notes' => ['required', 'string'],
            'iphone_checked' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $booking) {
            $rentalCode = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            Rental::create([
                'rental_code' => $rentalCode,
                'booking_id' => $booking->id,
                'item_id' => $booking->item_id,
                'user_id' => $booking->user_id,
                'handover_date' => now(),
                'due_date' => $booking->end_date,
                'initial_condition_notes' => $request->initial_condition_notes,
                'iphone_checked' => $request->has('iphone_checked') ? true : false,
                'status' => 'dipinjam',
            ]);

            $booking->update(['status' => 'completed']);
            $booking->item->update(['status' => 'dipinjam']);
        });

        return redirect()->route('admin.rentals.index')->with('success', 'Serah terima barang berhasil dicatat.');
    }

    // Fungsi untuk mengubah status rental menjadi 'terlambat' secara manual via tombol
    public function markAsLate(Rental $rental)
    {
        if ($rental->status !== 'dipinjam') {
            return back()->with('error', 'Hanya transaksi berstatus dipinjam yang dapat diubah ke terlambat.');
        }

        $rental->update([
            'status' => 'terlambat',
        ]);

        return redirect()->route('admin.rentals.index', ['status' => 'terlambat'])
                         ->with('success', 'Status transaksi berhasil diubah menjadi Terlambat.');
    }

    public function storeReturn(Request $request, Rental $rental)
    {
        if ($rental->status === 'dikembalikan') {
            return back()->with('error', 'Barang ini sudah dikembalikan sebelumnya.');
        }

        $request->validate([
            'final_condition' => ['required', 'in:baik,perlu_perawatan,rusak'],
            'final_condition_notes' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($request, $rental) {
            $returnDate = Carbon::now();
            $dueDate = Carbon::parse($rental->due_date);
            
            // Jika sebelumnya sudah ditandai terlambat secara manual atau lewat dari due_date
            $isLate = ($rental->status === 'terlambat') || $returnDate->gt($dueDate);
            $lateDays = $isLate ? max(1, $dueDate->diffInDays($returnDate, false)) : 0;
            
            $dailyFineRate = $rental->item->daily_fine_rate ?? 0;
            $totalFine = $isLate ? ($lateDays * $dailyFineRate) : 0;

            $returnRecord = ReturnRecord::create([
                'rental_id' => $rental->id,
                'return_date' => $returnDate,
                'final_condition' => $request->final_condition,
                'final_condition_notes' => $request->final_condition_notes,
                'is_late' => $isLate,
                'late_days' => $lateDays,
                'daily_fine_rate' => $dailyFineRate,
                'total_fine' => $totalFine,
            ]);

            if ($totalFine > 0) {
                Fine::create([
                    'return_id' => $returnRecord->id,
                    'user_id' => $rental->user_id,
                    'amount' => $totalFine,
                    'payment_status' => 'belum_lunas',
                ]);
            }

            $rental->update(['status' => 'dikembalikan']);

            $itemStatus = $request->final_condition === 'baik' ? 'tersedia' : ($request->final_condition === 'perlu_perawatan' ? 'maintenance' : 'rusak');
            
            if ($rental->item) {
                $rental->item->update([
                    'status' => $itemStatus,
                    'condition' => $request->final_condition,
                ]);
            }
        });

        return redirect()->route('admin.rentals.index', ['status' => 'dikembalikan'])->with('success', 'Pengembalian barang berhasil diproses.');
    }

    public function payFine(Request $request, Fine $fine)
    {
        $request->validate([
            'payment_notes' => ['nullable', 'string'],
        ]);

        $fine->update([
            'payment_status' => 'lunas',
            'paid_at' => now(),
            'payment_notes' => $request->payment_notes,
        ]);

        return back()->with('success', 'Pembayaran denda berhasil dikonfirmasi lunas.');
    }
}
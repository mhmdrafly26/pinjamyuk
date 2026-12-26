<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Rental;
use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan import ini di atas

class DashboardController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id(); // Menggunakan Auth::id()
        
        $activeBookingsCount = Booking::where('user_id', $userId)->where('status', 'pending')->count();
        $activeRentalsCount = Rental::where('user_id', $userId)->where('status', 'dipinjam')->count();
        $unpaidFinesCount = Fine::where('user_id', $userId)->where('payment_status', 'belum_lunas')->count();
        $unpaidFinesTotal = Fine::where('user_id', $userId)->where('payment_status', 'belum_lunas')->sum('amount');

        return view('peminjam.dashboard', compact('activeBookingsCount', 'activeRentalsCount', 'unpaidFinesCount', 'unpaidFinesTotal'));
    }

    public function rentals(Request $request)
    {
        $userId = Auth::id(); // Menggunakan Auth::id()
        $rentals = Rental::with(['item.category', 'returnRecord.fine'])
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);

        $fines = Fine::with(['returnRecord.rental.item'])
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return view('peminjam.rentals.index', compact('rentals', 'fines'));
    }
}
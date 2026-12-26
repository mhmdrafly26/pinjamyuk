<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Booking;
use App\Models\User;
use App\Models\Rental;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $activeBookingsCount = Booking::where('status', 'pending')->count();
        $activeRentalsCount = Rental::where('status', 'dipinjam')->count();
        $totalUsers = User::where('role', 'peminjam')->count();

        return view('admin.dashboard', compact(
            'totalItems', 
            'activeBookingsCount', 
            'activeRentalsCount', 
            'totalUsers'
        ));
    }
}
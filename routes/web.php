<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RentalController;
use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Peminjam\BookingController as PeminjamBookingController;
use App\Http\Controllers\Admin\BookingApprovalController;
use App\Http\Controllers\Peminjam\DashboardController as PeminjamDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Models\Item;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- RUTE PUBLIK & STATIS (Bisa diakses tanpa login) ---
Route::get('/', function () {
    // Mengambil 4 alat terbaru beserta data kategori dan fotonya
    $featuredItems = Item::with(['category', 'photos'])
        ->latest()
        ->take(4)
        ->get();

    return view('welcome', compact('featuredItems'));
})->name('home');
Route::get('/catalog', [PublicCatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{item}', [PublicCatalogController::class, 'show'])->name('catalog.show');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);


// --- RUTE ADMIN (Dilindungi Middleware Auth & Role Admin) ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
    Route::resource('items', ItemController::class);

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/bookings', [BookingApprovalController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/approve', [BookingApprovalController::class, 'approve'])->name('bookings.approve');
    Route::patch('/bookings/{booking}/reject', [BookingApprovalController::class, 'reject'])->name('bookings.reject');
    Route::post('/bookings/{booking}/handover', [RentalController::class, 'storeHandover'])->name('rentals.handover');

    // Rute Rentals, Pengembalian, & Tandai Terlambat (Dipastikan urut dan bersih dari duplikasi)
    Route::get('/rentals', [App\Http\Controllers\Admin\RentalController::class, 'index'])->name('rentals.index');
    Route::post('/rentals/{rental}/mark-late', [App\Http\Controllers\Admin\RentalController::class, 'markAsLate'])->name('rentals.mark_late');
    Route::post('/rentals/{rental}/return', [App\Http\Controllers\Admin\RentalController::class, 'storeReturn'])->name('rentals.return');
    
    // Denda
    Route::post('/fines/{fine}/pay', [App\Http\Controllers\Admin\RentalController::class, 'payFine'])->name('fines.pay');
});

// --- RUTE PEMINJAM (Dilindungi Middleware Auth & Role Peminjam) ---
Route::middleware(['auth', 'role:peminjam'])->prefix('peminjam')->name('peminjam.')->group(function () {
    Route::get('/dashboard', [PeminjamDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/rentals-history', [PeminjamDashboardController::class, 'rentals'])->name('rentals.index');

Route::get('/bookings/{booking}', [PeminjamBookingController::class, 'show'])->name('bookings.show');
    
    Route::patch('/bookings/{booking}/cancel', [PeminjamBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/bookings', [PeminjamBookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [PeminjamBookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{booking}/cancel', [PeminjamBookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Menangani pengiriman pesan dari form kontak (POST)
Route::post('/contact', function (\Illuminate\Http\Request $request) {
    // Validasi input form
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'subject' => ['required', 'string', 'max:255'],
        'message' => ['required', 'string'],
    ]);

    // Di sini Anda bisa menambahkan logika tambahan (seperti simpan ke DB atau kirim email)
    // Untuk saat ini kita kembalikan dengan pesan sukses

    return redirect()->route('contact')->with('success', 'Pesan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.');
})->name('contact.store');
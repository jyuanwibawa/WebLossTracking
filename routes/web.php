<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController; // <-- TAMBAHKAN INI
use App\Http\Controllers\ProductionOrderController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan rute web untuk aplikasi Anda.
|
*/

// --- Halaman Utama & Rute Publik ---
// Pengguna yang belum login akan diarahkan ke halaman login.
Route::get('/', function () {
    return view('auth.login');
});

// --- Rute Autentikasi ---
// Menggunakan 'guest' middleware agar pengguna yang sudah login tidak bisa mengakses halaman ini lagi.
Route::middleware(['guest'])->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

// Route logout hanya bisa diakses oleh pengguna yang sudah login.
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


// --- Rute yang Memerlukan Autentikasi ---
Route::middleware(['auth'])->group(function () {

    // --- Rute Dashboard ---
    // GANTI BLOK INI: Mengarahkan ke DashboardController untuk mengambil data dinamis.
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // ----------------------

    // --- Rute Profil Pengguna ---
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile');
    Route::patch('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile', [UserController::class, 'destroy'])->name('profile.destroy');

    // --- Rute Manajemen Data Produksi ---
    // Rute Resource untuk Production Orders (mencakup index, create, store, show, edit, update, destroy)
    Route::resource('production-orders', ProductionOrderController::class);

    // Rute tambahan untuk import dan export
    Route::prefix('production-orders')->name('production-orders.')->group(function () {
        Route::post('/import', [ProductionOrderController::class, 'import'])->name('import');
        Route::get('/export', [ProductionOrderController::class, 'export'])->name('export');
    });

    // Alias untuk akses mudah dari sidebar
    Route::get('/data-management', [ProductionOrderController::class, 'index'])->name('data-management');
});

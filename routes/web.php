<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductionOrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// --- Authentication Routes ---
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');


// --- Authenticated Routes ---
Route::middleware(['auth'])->group(function () {

    Route::get('/app', function () {
        return view('layouts.app');
    })->name('app');

    // Profile Routes
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile');
    Route::post('/profile', [UserController::class, 'updateProfile']);

    // --- Production Order & Data Management Routes ---

    // Custom Import Routes must be defined before the resource route
    Route::get('/production-orders/import', [ProductionOrderController::class, 'showImportForm'])->name('production-orders.import.form');
    Route::post('/production-orders/import', [ProductionOrderController::class, 'import'])->name('production-orders.import');

    // CRUD Resource Route for Production Orders
    Route::resource('production-orders', ProductionOrderController::class);

    // Link /data-management from sidebar to production order index
    Route::get('/data-management', [ProductionOrderController::class, 'index'])->name('data-management');
});

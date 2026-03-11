<?php

use Illuminate\Support\Facades\Route;

// Auth & Public
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Siswa\Auth\RegisterController;

// Siswa
use App\Http\Controllers\Siswa\StandController;
use App\Http\Controllers\Siswa\WalletController;
use App\Http\Controllers\Siswa\CartController;
use App\Http\Controllers\Siswa\CheckoutController;
use App\Http\Controllers\Siswa\OrderController as SiswaOrderController;
use App\Http\Controllers\Siswa\HomeController; // Import HomeController
use App\Http\Controllers\Siswa\DashboardController; // Dashboard Controller

// Penjual
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\Penjual\MenuController;
use App\Http\Controllers\Penjual\CategoryController;
use App\Http\Controllers\Penjual\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Home
Route::view('/', 'welcome')->name('home');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Register Pembeli Only
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('pembeli.register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('logout', [LoginController::class, 'logout'])->name('logout');


// =========================================================================
// 1. PEMBELI ROUTES
// =========================================================================
Route::middleware(['auth', 'role:pembeli'])->prefix('pembeli')->name('pembeli.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // Main Dashboard (Stats)
    Route::get('/home', [HomeController::class, 'index'])->name('home'); // Home (Menu List)
    
    // Stand Specific
    Route::get('/stands', [StandController::class, 'index'])->name('stands.index'); 
    
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{menu}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update'); // Update Qty
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');
    
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index'); // Show confirmation?
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store'); // Process

    // Order History
    Route::get('/orders', [SiswaOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [SiswaOrderController::class, 'show'])->name('orders.show');

    // Wallet (Existing feature)
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/topup', [WalletController::class, 'topupForm'])->name('wallet.topup');
    Route::post('/wallet/topup', [WalletController::class, 'topupStore'])->name('wallet.store'); 
});


// =========================================================================
// 3. PENJUAL ROUTES
// =========================================================================
Route::middleware(['auth', 'role:penjual'])->prefix('penjual')->name('penjual.')->group(function () {
    Route::get('/dashboard', [SellerOrderController::class, 'dashboard'])->name('dashboard');
    
    // Orders Management
    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}', [SellerOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Users Management
    Route::get('/users', [App\Http\Controllers\Penjual\UserController::class, 'index'])->name('users.index');
    
    // Menu Management (Specific to Stand)
    Route::resource('menus', MenuController::class);
    Route::resource('categories', CategoryController::class);

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
});

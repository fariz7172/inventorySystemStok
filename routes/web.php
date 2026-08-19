<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\InventoryMovementController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\FrontController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Storefront Route
Route::get('/', [FrontController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    
    // ==========================================
    // ADMIN ONLY ROUTES
    // ==========================================
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('products', ProductController::class)->except(['create', 'show', 'edit']);
        Route::resource('stores', StoreController::class)->except(['create', 'show', 'edit']);
        
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    });

    // ==========================================
    // GUDANG & ADMIN ROUTES
    // ==========================================
    Route::middleware(['role:gudang,admin'])->group(function () {
        Route::get('/inbound', [InventoryMovementController::class, 'inboundIndex'])->name('inbound.index');
        Route::post('/inbound', [InventoryMovementController::class, 'inboundStore'])->name('inbound.store');
        
        Route::get('/transfer', [InventoryMovementController::class, 'transferIndex'])->name('transfer.index');
        Route::post('/transfer', [InventoryMovementController::class, 'transferStore'])->name('transfer.store');
        Route::get('/transfer/{id}/surat-jalan', [InventoryMovementController::class, 'suratJalan'])->name('transfer.surat-jalan');
        Route::post('/transfer/{id}/cancel', [InventoryMovementController::class, 'cancelTransfer'])->name('transfer.cancel');
    });

    // ==========================================
    // KASIR & ADMIN ROUTES
    // ==========================================
    Route::middleware(['role:kasir,admin'])->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('/pos/receipts', [PosController::class, 'receipts'])->name('pos.receipts');
        Route::get('/pos/history', [PosController::class, 'history'])->name('pos.history');
        Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
        Route::get('/pos/receipt/{id}', [PosController::class, 'receipt'])->name('pos.receipt');
        Route::post('/pos/receive/{id}', [PosController::class, 'receiveTransfer'])->name('pos.receive');
    });
});

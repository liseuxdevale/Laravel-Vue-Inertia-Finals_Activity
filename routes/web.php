<?php
// routes/web.php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ── Public landing ─────────────────────────────────────────
Route::get('/', fn() => Inertia::render('Welcome'))->name('home');


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin'       => Route::has('login'),
        'canRegister'    => Route::has('register'),
        'laravelVersion' => app()->version(),
        'phpVersion'     => PHP_VERSION,
    ]);
});

// ── Authenticated & Verified routes (Breeze provides auth routes) ─
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // Products CRUD
    Route::resource('products', ProductController::class);

    // Suppliers CRUD
    Route::resource('suppliers', SupplierController::class);

    // Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::patch('/inventory/{inventory}/restock', [InventoryController::class, 'restock'])->name('inventory.restock');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
});

require __DIR__ . '/auth.php';

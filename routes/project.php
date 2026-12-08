<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

// Shared by admin and staff.
Route::middleware('auth')->group(function () {
    Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
    Route::get('/produk/{product:sku}', [ProductController::class, 'show'])->name('products.show');
    Route::post('/produk/{product:sku}/mutasi', [MovementController::class, 'store'])->name('movements.store');
    Route::get('/mutasi', [MovementController::class, 'index'])->name('movements.index');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', StaffController::class)->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('products', ProductAdminController::class)->except(['index', 'show']);
    Route::resource('suppliers', SupplierController::class)->except('show');
    Route::get('purchase-orders', [PurchaseOrderController::class, 'index'])->name('po.index');
    Route::get('purchase-orders/create', [PurchaseOrderController::class, 'create'])->name('po.create');
    Route::post('purchase-orders', [PurchaseOrderController::class, 'store'])->name('po.store');
    Route::get('purchase-orders/{po}', [PurchaseOrderController::class, 'show'])->name('po.show');
    Route::patch('purchase-orders/{po}', [PurchaseOrderController::class, 'update'])->name('po.update');
});

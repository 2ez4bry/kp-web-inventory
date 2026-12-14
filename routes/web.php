<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// Halaman login (tanpa perlu login)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Proses login dibatasi maksimal 5 percobaan per menit
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.post');

// Semua halaman di dalam grup ini wajib login terlebih dahulu
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/credits', [DashboardController::class, 'credits'])->name('credits');

    // Modul Bahan Baku
    Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients.index');
    Route::post('/ingredients', [IngredientController::class, 'store'])->name('ingredients.store');
    Route::put('/ingredients/{ingredient}', [IngredientController::class, 'update'])->name('ingredients.update');
    Route::delete('/ingredients/{ingredient}', [IngredientController::class, 'destroy'])->name('ingredients.destroy');

    // Modul Supplier
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

    // Modul Barang Masuk
    Route::get('/stock-ins', [StockInController::class, 'index'])->name('stock-ins.index');
    Route::post('/stock-ins', [StockInController::class, 'store'])->name('stock-ins.store');
    Route::delete('/stock-ins/{stockIn}', [StockInController::class, 'destroy'])->name('stock-ins.destroy');

    // Modul Barang Keluar
    Route::get('/stock-outs', [StockOutController::class, 'index'])->name('stock-outs.index');
    Route::post('/stock-outs', [StockOutController::class, 'store'])->name('stock-outs.store');
    Route::delete('/stock-outs/{stockOut}', [StockOutController::class, 'destroy'])->name('stock-outs.destroy');

    // Modul Stok Opname
    Route::get('/stock-adjustments', [StockAdjustmentController::class, 'index'])->name('stock-adjustments.index');
    Route::post('/stock-adjustments', [StockAdjustmentController::class, 'store'])->name('stock-adjustments.store');
    Route::delete('/stock-adjustments/{stockOpname}', [StockAdjustmentController::class, 'destroy'])->name('stock-adjustments.destroy');

    // Modul Laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/password', [SettingController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/reset-database', [SettingController::class, 'resetDatabase'])->name('settings.reset-database');
});

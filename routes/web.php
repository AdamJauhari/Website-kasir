<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\HistoryController;
use Illuminate\Support\Facades\Route;

// Halaman utama → redirect ke kasir
Route::get('/', function () {
    return redirect()->route('cashier.index');
});

// =====================================================
// MODUL GUDANG (INVENTORY)
// Route::resource otomatis membuat route:
//   GET    /inventory          → index   (daftar barang)
//   GET    /inventory/create   → create  (form tambah)
//   POST   /inventory          → store   (simpan)
//   GET    /inventory/{id}/edit → edit   (form edit)
//   PUT    /inventory/{id}     → update  (update)
//   DELETE /inventory/{id}     → destroy (hapus)
// =====================================================
Route::resource('inventory', InventoryController::class);

// =====================================================
// MODUL KASIR (POS)
// =====================================================
Route::prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/', [CashierController::class, 'index'])->name('index');
    Route::get('/search', [CashierController::class, 'search'])->name('search');
    Route::post('/checkout', [CashierController::class, 'checkout'])->name('checkout');
});

// =====================================================
// MODUL RIWAYAT (LAPORAN)
// =====================================================
Route::prefix('history')->name('history.')->group(function () {
    Route::get('/', [HistoryController::class, 'index'])->name('index');
    Route::get('/{transaction}', [HistoryController::class, 'show'])->name('show');
});

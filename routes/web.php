<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriObatController;
use App\Http\Controllers\SatuanObatController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\StokObatController;
use App\Http\Controllers\StokAwalController;
use App\Http\Controllers\PenjualanController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard Admin dan Kasir
Route::middleware(['auth'])->group(function () {

   

    Route::resource('kategori-obat', KategoriObatController::class)
    ->except(['show'])
    ->names('admin.kategori-obat');

    Route::resource('satuan-obat', SatuanObatController::class)
    ->except(['show'])
    ->names('admin.satuan-obat');

    Route::resource('supplier', SupplierController::class)
    ->except(['show'])
    ->names('admin.supplier');

    Route::resource('obat', ObatController::class)
    ->except(['show'])
    ->names('admin.obat');

    Route::resource('pembelian', PembelianController::class)
    ->only(['index', 'create', 'store','show','destroy']);

    Route::get('pembelian/{id}/cetak', [PembelianController::class, 'cetak'])
    ->name('pembelian.cetak');

     Route::resource('penjualan', PenjualanController::class)
    ->only(['index', 'create', 'store', 'show']);


    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Khusus Admin
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('dashboard');
    })->name('admin.dashboard');

    Route::get('stok-obat', [StokObatController::class, 'index'])
    ->name('stok.index');

    Route::get('/stok/awal', [StokAwalController::class, 'create'])
    ->name('stok.awal');

    Route::post('/stok/awal', [StokAwalController::class, 'store'])
    ->name('stok.awal.store');

});

// Khusus Kasir
Route::middleware(['auth', 'kasir'])->group(function () {

    Route::get('/kasir/dashboard', function () {
        return view('dashboard');
    })->name('kasir.dashboard');

   

});

require __DIR__.'/auth.php';
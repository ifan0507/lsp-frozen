<?php

use App\Http\Controllers\BantuanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StokOpnameController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan');
Route::get('/kategori-barang', [CategoryController::class, 'index'])->name('kategori-barang');
Route::get('/kategori-barang/{id}', [CategoryController::class, 'edit'])->name('kategori-barang-edit');
Route::post('/kategori-barang', [CategoryController::class, 'store'])->name('kategori-barang-post');
Route::put('/kategori-barang/update/{id}', [CategoryController::class, 'update'])->name('kategori-barang-update');
Route::put('/kategori-barang/activate/{id}', [CategoryController::class, 'activate'])->name('kategori-barang-activate');
Route::delete('/kategori-barang/delete/{id}', [CategoryController::class, 'destroy'])->name('kategori-barang-delete');

Route::get('/barang', [BarangController::class, 'index'])->name('barang');
Route::get('/barang/create', [BarangController::class, 'create'])->name('barang-create');
Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
Route::get('/barang/{id}', [BarangController::class, 'show'])->name('barang-show');
Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang-edit');
Route::put('/barang/update/{id}', [BarangController::class, 'update'])->name('barang-update');
Route::put('/barang/activate/{id}', [BarangController::class, 'activate'])->name('barang-activate');
Route::delete('/barang/delete/{id}', [BarangController::class, 'destroy'])->name('barang-delete');

Route::get('/stok-opname', [StokOpnameController::class, 'index'])->name('stok-opname');
Route::get('/stok-opname/create', [StokOpnameController::class, 'create'])->name('stok-opname.create');
Route::get('/stok-opname/{id}', [StokOpnameController::class, 'show'])->name('stok-opname.show');
Route::post('/stok-opname/keranjang', [StokOpnameController::class, 'storeKeranjang'])->name('keranjang.store');
Route::post('/stok-opname/store', [StokOpnameController::class, 'store'])->name('stok-opname.store');
Route::delete('/stok-opname/keranjang/{id}', [StokOpnameController::class, 'destroyKeranjang'])->name('keranjang.destroy');

Route::get('/keranjang/search-barang', [StokOpnameController::class, 'searchBarang'])->name('keranjang.search-barang');
Route::put('/keranjang/update/{id}', [StokOpnameController::class, 'updateKeranjang'])->name('keranjang.update');

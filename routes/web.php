<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check() && auth()->user()->usertype === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Produk
        Route::get('/produk', [Admin\ProdukController::class, 'index'])->name('products.index');
        Route::post('/produk', [Admin\ProdukController::class, 'store'])->name('products.store');
        Route::put('/produk/{produk}', [Admin\ProdukController::class, 'update'])->name('products.update');
        Route::delete('/produk/{produk}', [Admin\ProdukController::class, 'destroy'])->name('products.destroy');

        // Kategori
        Route::post('/kategori', [Admin\KategoriController::class, 'store'])->name('categories.store');
        Route::put('/kategori/{kategori}', [Admin\KategoriController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{kategori}', [Admin\KategoriController::class, 'destroy'])->name('categories.destroy');

        // Lainnya
        Route::get('/services', [Admin\ServiceController::class, 'index'])->name('services.index');
        Route::get('/kasirs', [Admin\KasirController::class, 'index'])->name('kasirs.index');
        Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('Laporan.index');
        Route::get('/laporan/export/pdf', [Admin\LaporanController::class, 'exportPdf'])->name('Laporan.pdf');
        Route::get('/laporan/export/excel', [Admin\LaporanController::class, 'exportExcel'])->name('Laporan.excel');
    });
});
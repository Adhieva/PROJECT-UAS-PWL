<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Kasir;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->usertype === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('kasir.katalog');
});

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Khusus admin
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
        Route::resource('layanan', Admin\LayananController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('kasir', Admin\KasirController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('report.index');
    });

    // Khusus kasir
    Route::middleware('kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/katalog', [Kasir\KatalogController::class, 'index'])->name('katalog');
        Route::post('/keranjang', [Kasir\KeranjangController::class, 'add'])->name('cart.add');

        // Halaman sementara, belum dibuat fiturnya
        Route::view('/transaksi', 'kasir.kosong', ['judul' => 'Transaksi'])->name('cart.index');
        Route::view('/riwayat', 'kasir.kosong', ['judul' => 'Riwayat'])->name('history');
    });
});

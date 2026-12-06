<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Kasir;
use App\Http\Controllers\StrukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->usertype === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('kasir.katalog');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // edit profil
    Route::get('/akun', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/akun', [ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::put('/akun/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    // Struk: admin boleh semua, kasir hanya transaksinya sendiri (dicek di controller)
    Route::get('/struk/{transaksi}', [StrukController::class, 'show'])->name('receipt');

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

        // Layanan
        Route::get('/layanan', [Admin\LayananController::class, 'index'])->name('layanan.index');
        Route::post('/layanan', [Admin\LayananController::class, 'store'])->name('layanan.store');
        Route::put('/layanan/{layanan}', [Admin\LayananController::class, 'update'])->name('layanan.update');
        Route::delete('/layanan/{layanan}', [Admin\LayananController::class, 'destroy'])->name('layanan.destroy');

        // User kasir
        Route::get('/kasir', [Admin\KasirController::class, 'index'])->name('kasir.index');
        Route::post('/kasir', [Admin\KasirController::class, 'store'])->name('kasir.store');
        Route::put('/kasir/{kasir}', [Admin\KasirController::class, 'update'])->name('kasir.update');
               Route::delete('/kasir/{kasir}', [Admin\KasirController::class, 'destroy'])->name('kasir.destroy');

        // Laporan
        Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [Admin\LaporanController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/excel', [Admin\LaporanController::class, 'exportExcel'])->name('laporan.excel');
    });

    // Khusus kasir
    Route::middleware('kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/katalog', [Kasir\KatalogController::class, 'index'])->name('katalog');
        Route::post('/keranjang', [Kasir\KeranjangController::class, 'add'])->name('cart.add');

        // Transaksi (keranjang + pembayaran)
        Route::get('/transaksi', [Kasir\TransaksiController::class, 'index'])->name('cart.index');
        Route::patch('/transaksi/{keranjang}', [Kasir\TransaksiController::class, 'update'])->name('cart.update');
        Route::delete('/transaksi/{keranjang}', [Kasir\TransaksiController::class, 'remove'])->name('cart.remove');
        Route::post('/transaksi/bayar', [Kasir\TransaksiController::class, 'checkout'])->name('cart.checkout');

        // Riwayat
        Route::get('/riwayat', [Kasir\RiwayatController::class, 'index'])->name('history');
    });
});

    Route::get('/storage/{path}', function (string $path) {
        $base = realpath(storage_path('app/public'));
        $file = realpath($base.'/'.$path);

        abort_unless($file && str_starts_with($file, $base.DIRECTORY_SEPARATOR) && is_file($file), 404);

        return response()->file($file);
    })->where('path', '.*');
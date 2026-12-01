<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman awal: arahkan sesuai status login
Route::get('/', function () {
    if (auth()->check() && auth()->user()->usertype === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Khusus admin
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/products', [Admin\ProductController::class, 'index'])->name('products.index');
        Route::get('/services', [Admin\ServiceController::class, 'index'])->name('services.index');
        Route::get('/kasirs', [Admin\KasirController::class, 'index'])->name('kasirs.index');
        Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('report.index');
    });
});
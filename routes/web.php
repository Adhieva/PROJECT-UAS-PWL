<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home', function () {
    return view('home');
});

<<<<<<< HEAD
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
=======
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Sementara tanpa middleware
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/products', [Admin\ProductController::class, 'index'])->name('products.index');
    Route::get('/services', [Admin\ServiceController::class, 'index'])->name('services.index');
    Route::get('/kasirs', [Admin\KasirController::class, 'index'])->name('kasirs.index');
    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('report.index');
});
>>>>>>> 1f2644e0aa1a3be7a6847807a151c79b78a55545

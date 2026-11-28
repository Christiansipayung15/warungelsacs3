<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.reset');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
    Route::post('/dashboard/barang', [ProductController::class, 'store'])->name('dashboard.store');
    Route::put('/dashboard/barang/{product}', [ProductController::class, 'update'])->name('dashboard.update');
    Route::delete('/dashboard/barang/{product}', [ProductController::class, 'destroy'])->name('dashboard.destroy');

    Route::post('/dashboard/laporan', [ProductController::class, 'storeReport'])->name('dashboard.laporan.store');
    Route::delete('/dashboard/laporan/{report}', [ProductController::class, 'destroyReport'])->name('dashboard.laporan.destroy');

    Route::post('/dashboard/profil-foto', [ProductController::class, 'updateAvatar'])->name('dashboard.avatar.update');

    Route::post('/dashboard/catat-barang', [ProductController::class, 'storeCatatBarang'])->name('dashboard.catat-barang.store');
    Route::put('/dashboard/catat-barang/{catatBarang}', [ProductController::class, 'updateCatatBarang'])->name('dashboard.catat-barang.update');
    Route::delete('/dashboard/catat-barang/{catatBarang}', [ProductController::class, 'destroyCatatBarang'])->name('dashboard.catat-barang.destroy');
    Route::get('/dashboard/catat-barang/export-pdf', [ProductController::class, 'exportCatatBarangPdf'])
        ->name('dashboard.catat-barang.export-pdf');
});
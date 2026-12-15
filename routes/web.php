<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TanamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/koleksi/{tanaman}', [HomeController::class, 'show'])->name('koleksi.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tanaman/export-pdf', [TanamanController::class, 'exportPdf'])->name('tanaman.pdf');
    Route::resource('tanaman', TanamanController::class)
        ->except(['show'])
        ->parameters(['tanaman' => 'tanaman']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminOnly;
use App\Http\Controllers\DashboardController;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dito idadagdag ang mga CRUD routes (suppliers, medicines, atbp.)
    Route::resource('suppliers', SupplierController::class);
    Route::resource('medicines', MedicineController::class)->except('show');
    Route::resource('stock-ins', StockInController::class)->except('show');
    Route::resource('sales', SaleController::class);
    Route::middleware(AdminOnly::class)->group(function () {
    Route::resource('users', UserController::class)->except('show');
});
});
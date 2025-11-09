<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Simple auth routes (if you used previous controllers)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Protected dashboard
Route::middleware('auth')->group(function () {
    // Route::get('/', [DashboardController::class, 'index'])
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');; // alias
    Route::post('/transactions', [DashboardController::class, 'storeTransaction'])->name('transactions.store');
});

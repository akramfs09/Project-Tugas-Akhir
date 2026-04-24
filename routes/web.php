<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Redirect root ke halaman login
Route::get('/', function () {
    return redirect('/login');
});

// Guest routes (untuk user yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginRegisterForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post'); // Optional name
    Route::post('/register', [AuthController::class, 'register'])->name('register'); // ✅ TAMBAHKAN NAME
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Customer routes
    Route::middleware(['role:customer'])->prefix('customer')->group(function () {
        Route::get('/dashboard', function () {
            return view('customer.dashboard');
        })->name('customer.dashboard');
    });
    
    // Admin routes
    Route::middleware(['role:admin,super_admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });
});
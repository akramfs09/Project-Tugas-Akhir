<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ==========================================
// PUBLIC ROUTES (Semua pengunjung)
// ==========================================

// Halaman utama - Katalog Properti Publik
Route::get('/', [PublicController::class, 'index'])->name('home');

// ==========================================
// GUEST ROUTES (Hanya untuk yang BELUM login)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginRegisterForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    // ==========================================
    // OTP VERIFICATION ROUTES (REGISTER)
    // ==========================================
    Route::get('/verify-otp', [AuthController::class, 'showOtpForm'])->name('verification.otp.form');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verification.otp.verify');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('verification.otp.resend');

    // ==========================================
    // FORGOT PASSWORD ROUTES (RESET VIA OTP)
    // ==========================================
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])
        ->name('password.request');
    
    Route::post('/forgot-password', [AuthController::class, 'sendResetOtp'])
        ->middleware('throttle:1,2')
        ->name('password.email');
    
    Route::get('/reset-password', [AuthController::class, 'showResetOtpForm'])
        ->name('password.otp.form');
    
    Route::post('/reset-password/verify', [AuthController::class, 'verifyResetOtp'])
        ->name('password.otp.verify');
    
    Route::post('/reset-password/resend', [AuthController::class, 'resendResetOtp'])
        ->name('password.otp.resend');
    
    Route::get('/new-password', [AuthController::class, 'showNewPasswordForm'])
        ->name('password.new.form');
    
    Route::post('/new-password', [AuthController::class, 'updateNewPassword'])
        ->name('password.update');
});

// ==========================================
// AUTHENTICATED ROUTES (Harus SUDAH login)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Logout (POST method untuk keamanan)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ==========================================
    // CUSTOMER ROUTES (Role: customer)
    // ==========================================
    Route::middleware(['role:customer'])
        ->prefix('customer')
        ->name('customer.')
        ->group(function () {
            
            Route::get('/dashboard', function () {
                return view('customer.dashboard');
            })->name('dashboard');
        });

    // ==========================================
    // SELLER ROUTES (Customer yang sudah jadi seller)
    // ==========================================
    Route::middleware(['role:customer', 'seller'])
        ->prefix('seller')
        ->name('seller.')
        ->group(function () {
            
            Route::get('/dashboard', function () {
                return view('seller.dashboard');
            })->name('dashboard');
        });

    // ==========================================
    // ADMIN ROUTES (Role: admin, super_admin)
    // ==========================================
    Route::middleware(['role:admin,super_admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            
            // Dashboard
            Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
            
            // Verifikasi Seller
            Route::get('/seller-verifications', [AdminController::class, 'sellerVerifications'])->name('seller-verifications.index');
            Route::get('/seller-verifications/{seller}', [AdminController::class, 'showSellerVerification'])->name('seller-verifications.show');
            Route::post('/seller-verifications/{seller}/approve', [AdminController::class, 'approveSeller'])->name('seller-verifications.approve');
            Route::post('/seller-verifications/{seller}/reject', [AdminController::class, 'rejectSeller'])->name('seller-verifications.reject');
        });

    // ==========================================
    // SUPER ADMIN ROUTES (Hanya Super Admin)
    // ==========================================
    Route::middleware(['auth', 'role:super_admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/admins', [AdminManagementController::class, 'index'])->name('admins.index');
            Route::get('/admins/create', [AdminManagementController::class, 'create'])->name('admins.create');
            Route::post('/admins', [AdminManagementController::class, 'store'])->name('admins.store');
            Route::delete('/admins/{user}', [AdminManagementController::class, 'destroy'])->name('admins.destroy');
        });
});
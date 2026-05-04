<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Cek apakah user memiliki salah satu role yang diizinkan
        $hasRole = false;
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                $hasRole = true;
                break;
            }
        }

        if (!$hasRole) {
            abort(403, 'Unauthorized access.');
        }

        // Untuk customer, wajib verifikasi OTP
        if ($user->hasRole('customer') && !$user->hasVerifiedEmail()) {
            // Simpan user_id di session agar bisa lanjut verifikasi
            session(['otp_user_id' => $user->id]);
            
            return redirect()->route('verification.otp.form')
                ->with('error', 'Anda harus verifikasi email terlebih dahulu.');
        }

        return $next($request);
    }
}
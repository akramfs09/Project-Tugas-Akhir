<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user->isVerifiedSeller()) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Anda harus menjadi seller terverifikasi terlebih dahulu.');
        }

        return $next($request);
    }
}
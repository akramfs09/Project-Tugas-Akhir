<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();
                
                // Arahkan admin ke dashboard admin
                if ($user->isAdmin()) {
                    return redirect()->route('admin.dashboard');
                }
                
                // Arahkan customer ke dashboard customer
                return redirect()->route('customer.dashboard');
            }
        }

        return $next($request);
    }
}
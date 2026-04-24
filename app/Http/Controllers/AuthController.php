<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\CustomerProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showLoginRegisterForm()
    {
        return view('auth.login-register');
    }

    public function register(RegisterRequest $request)
    {
        try {
            DB::beginTransaction();

            // Get customer role
            $customerRole = Role::where('nama_role', 'customer')->firstOrFail();

            // Create user
            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $customerRole->id,
            ]);

            // Create customer profile
            CustomerProfile::create([
                'user_id' => $user->id,
                'nama_lengkap' => $request->nama_lengkap,
                'no_hp' => $request->no_hp,
            ]);

            DB::commit();

            // Login the user
            Auth::login($user);

            return redirect()->route('customer.dashboard')->with('success', 'Registrasi berhasil! Selamat datang di platform katalog properti.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat registrasi. Silakan coba lagi.')->withInput();
        }
    }

    public function login(LoginRequest $request)
    {
        $key = 'login_attempts_' . $request->ip();
        
        // Check rate limiting
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->with('error', "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.")->withInput();
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            // Redirect berdasarkan role
            $user = Auth::user();
            
            if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
                return redirect()->intended(route('admin.dashboard'));
            }
            
            return redirect()->intended(route('customer.dashboard'));
        }

        // Increment rate limiter
        RateLimiter::hit($key, 60);
        
        // Generic error message
        return back()->with('error', 'Email atau Password salah')->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }
}
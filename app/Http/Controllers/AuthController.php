<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Mail\OtpMail;
use App\Models\CustomerProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLoginRegisterForm()
    {
        // Jika user sudah login, redirect ke dashboard
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
                return redirect()->intended(route('admin.dashboard'));
            }
            return redirect()->intended(route('customer.dashboard'));
        }
        
        return view('auth.login-register');
    }

    /**
     * REGISTER - Simpan user + kirim OTP via email
     */
    public function register(RegisterRequest $request)
    {
        try {
            $otp = (string) rand(100000, 999999);
            
            session([
                'register_data' => [
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'nama_lengkap' => $request->nama_lengkap,
                    'no_hp' => $request->no_hp,
                    'otp' => Hash::make($otp),
                    'otp_expires_at' => now()->addMinutes(10)->timestamp,
                    'otp_attempts' => 0,
                    'otp_resent_at' => now()->timestamp,
                ]
            ]);

            $user = (object) ['email' => $request->email, 'profile' => (object) ['nama_lengkap' => $request->nama_lengkap]];
            Mail::to($request->email)->send(new OtpMail($otp, $user));

            Log::info('OTP dikirim ke: ' . $request->email . ' | OTP: ' . $otp);

            return redirect()->route('verification.otp.form')
                ->with('success', 'Kode OTP telah dikirim ke email Anda: ' . $request->email);

        } catch (\Exception $e) {
            Log::error('Error saat registrasi: ' . $e->getMessage());
            return back()
                ->with('error', 'Terjadi kesalahan saat registrasi. Silakan coba lagi.')
                ->withInput();
        }
    }

    /**
     * Tampilkan form input OTP
     */
    public function showOtpForm()
    {
        $registerData = session('register_data');
        
        if (!$registerData) {
            return redirect()->route('login')
                ->with('error', 'Sesi habis. Silakan daftar kembali.');
        }

        $user = (object) [
            'email' => $registerData['email'],
            'profile' => (object) [
                'nama_lengkap' => $registerData['nama_lengkap'] ?? $registerData['email']
            ],
        ];

        // Hitung cooldown menggunakan timestamp
        $canResend = true;
        $resendCooldown = 0;
        
        if (isset($registerData['otp_resent_at'])) {
            $now = time();
            $resentAt = (int) $registerData['otp_resent_at'];
            $diffInSeconds = $now - $resentAt;
            
            if ($diffInSeconds < 60) {
                $canResend = false;
                $resendCooldown = 60 - $diffInSeconds;
            }
        }

        return view('auth.verify-otp', compact('user', 'canResend', 'resendCooldown'));
    }

    /**
     * Verifikasi OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'otp.size' => 'Kode OTP harus 6 digit.',
        ]);

        $registerData = session('register_data');
        
        if (!$registerData) {
            return redirect()->route('register')
                ->with('error', 'Sesi habis. Silakan daftar kembali.');
        }

        // Cek expired menggunakan timestamp
        if (time() > $registerData['otp_expires_at']) {
            session()->forget('register_data');
            return redirect()->route('register')
                ->with('error', 'Kode OTP sudah kadaluarsa. Silakan daftar ulang.');
        }

        // Verifikasi OTP
        if (!Hash::check($request->otp, $registerData['otp'])) {
            $registerData['otp_attempts']++;
            session(['register_data' => $registerData]);
            
            if ($registerData['otp_attempts'] >= 5) {
                session()->forget('register_data');
                return redirect()->route('register')
                    ->with('error', 'Terlalu banyak percobaan. Silakan daftar ulang.');
            }
            
            return back()->with('error', 'Kode OTP salah. Silakan coba lagi.');
        }

        // OTP benar - simpan user
        try {
            DB::beginTransaction();

            $customerRole = Role::where('nama_role', 'customer')->firstOrFail();

            $user = User::create([
                'email' => $registerData['email'],
                'password' => $registerData['password'],
                'role_id' => $customerRole->id,
                'email_verified_at' => now(),
            ]);

            CustomerProfile::create([
                'user_id' => $user->id,
                'nama_lengkap' => $registerData['nama_lengkap'],
                'no_hp' => $registerData['no_hp'],
            ]);

            DB::commit();

            session()->forget('register_data');

            Auth::login($user);

            return redirect()->route('customer.dashboard')
                ->with('success', 'Registrasi berhasil! Selamat datang di HousePoint.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error menyimpan user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    /**
     * Kirim ulang OTP (dengan limit 1 menit)
     */
    public function resendOtp()
    {
        $registerData = session('register_data');
        
        if (!$registerData) {
            return redirect()->route('register')
                ->with('error', 'Sesi habis. Silakan daftar kembali.');
        }

        // Cek cooldown menggunakan timestamp
        if (isset($registerData['otp_resent_at'])) {
            $now = time();
            $resentAt = (int) $registerData['otp_resent_at'];
            $diffInSeconds = $now - $resentAt;
            
            if ($diffInSeconds < 60) {
                $remaining = 60 - $diffInSeconds;
                return back()->with('error', "Silakan tunggu {$remaining} detik sebelum kirim ulang.");
            }
        }

        // Generate OTP baru
        $otp = (string) rand(100000, 999999);
        
        $registerData['otp'] = Hash::make($otp);
        $registerData['otp_expires_at'] = now()->addMinutes(10)->timestamp;
        $registerData['otp_attempts'] = 0;
        $registerData['otp_resent_at'] = now()->timestamp;
        session(['register_data' => $registerData]);

        // Kirim email
        try {
            $user = (object) ['email' => $registerData['email'], 'profile' => (object) ['nama_lengkap' => $registerData['nama_lengkap']]];
            Mail::to($registerData['email'])->send(new OtpMail($otp, $user));
            Log::info('OTP baru dikirim ke: ' . $registerData['email']);
            
            return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
        } catch (\Exception $e) {
            Log::error('Gagal kirim ulang OTP: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim OTP. Silakan coba lagi.');
        }
    }

    public function login(LoginRequest $request)
    {
        $key = 'login_attempts_' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->with('error', "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.")->withInput();
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            $user = Auth::user();
            
            if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
                return redirect()->intended(route('admin.dashboard'));
            }
            
            return redirect()->intended(route('customer.dashboard'));
        }

        RateLimiter::hit($key, 60);
        
        return back()->with('error', 'Email atau Password salah')->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }

    // ==========================================
    // FORGOT PASSWORD METHODS
    // ==========================================

    /**
     * Tampilkan form lupa password
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Kirim OTP untuk reset password
     */
    public function sendResetOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'Email tidak ditemukan di sistem kami.',
        ]);

        $user = User::where('email', $request->email)->first();

        $otp = (string) rand(100000, 999999);

        session([
            'reset_data' => [
                'email' => $user->email,
                'user_id' => $user->id,
                'otp' => Hash::make($otp),
                'otp_expires_at' => now()->addMinutes(10)->timestamp,
                'otp_attempts' => 0,
                'otp_resent_at' => now()->timestamp,
            ]
        ]);

        try {
            $mailUser = (object) [
                'email' => $user->email,
                'profile' => (object) [
                    'nama_lengkap' => $user->profile->nama_lengkap ?? $user->email
                ]
            ];
            Mail::to($user->email)->send(new OtpMail($otp, $mailUser));
            Log::info('OTP Reset dikirim ke: ' . $user->email . ' | OTP: ' . $otp);
        } catch (\Exception $e) {
            Log::error('Gagal kirim OTP Reset: ' . $e->getMessage());
        }

        return redirect()->route('password.otp.form')
            ->with('success', 'Kode OTP telah dikirim ke email Anda.');
    }

    /**
     * Tampilkan form OTP reset
     */
    public function showResetOtpForm()
    {
        $resetData = session('reset_data');
        
        if (!$resetData) {
            return redirect()->route('password.request')
                ->with('error', 'Sesi habis. Silakan ulangi lagi.');
        }

        $user = (object) ['email' => $resetData['email']];

        $canResend = true;
        $resendCooldown = 0;
        
        if (isset($resetData['otp_resent_at'])) {
            $now = time();
            $resentAt = (int) $resetData['otp_resent_at'];
            $diffInSeconds = $now - $resentAt;
            
            if ($diffInSeconds < 60) {
                $canResend = false;
                $resendCooldown = 60 - $diffInSeconds;
            }
        }

        return view('auth.verify-reset-otp', compact('user', 'canResend', 'resendCooldown'));
    }

    /**
     * Verifikasi OTP reset
     */
    public function verifyResetOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'otp.size' => 'Kode OTP harus 6 digit.',
        ]);

        $resetData = session('reset_data');
        
        if (!$resetData) {
            return redirect()->route('password.request')
                ->with('error', 'Sesi habis. Silakan ulangi lagi.');
        }

        if (time() > $resetData['otp_expires_at']) {
            session()->forget('reset_data');
            return redirect()->route('password.request')
                ->with('error', 'Kode OTP sudah kadaluarsa. Silakan ulangi lagi.');
        }

        if (!Hash::check($request->otp, $resetData['otp'])) {
            $resetData['otp_attempts']++;
            session(['reset_data' => $resetData]);
            
            if ($resetData['otp_attempts'] >= 5) {
                session()->forget('reset_data');
                return redirect()->route('password.request')
                    ->with('error', 'Terlalu banyak percobaan. Silakan ulangi lagi.');
            }
            
            return back()->with('error', 'Kode OTP salah. Silakan coba lagi.');
        }

        $resetData['otp_verified'] = true;
        session(['reset_data' => $resetData]);

        return redirect()->route('password.new.form')
            ->with('success', 'OTP benar. Silakan buat password baru.');
    }

    /**
     * Tampilkan form password baru
     */
    public function showNewPasswordForm()
    {
        $resetData = session('reset_data');
        
        if (!$resetData || !isset($resetData['otp_verified']) || !$resetData['otp_verified']) {
            return redirect()->route('password.request')
                ->with('error', 'Akses tidak sah. Silakan ulangi lagi.');
        }

        return view('auth.new-password', ['email' => $resetData['email']]);
    }

    /**
     * Simpan password baru
     */
    public function updateNewPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $resetData = session('reset_data');
        
        if (!$resetData || !isset($resetData['otp_verified'])) {
            return redirect()->route('password.request')
                ->with('error', 'Sesi habis. Silakan ulangi lagi.');
        }

        $user = User::findOrFail($resetData['user_id']);
        $user->password = Hash::make($request->password);
        $user->save();

        session()->forget('reset_data');

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    }

    /**
     * Kirim ulang OTP reset
     */
    public function resendResetOtp()
    {
        $resetData = session('reset_data');
        
        if (!$resetData) {
            return redirect()->route('password.request')
                ->with('error', 'Sesi habis. Silakan ulangi lagi.');
        }

        if (isset($resetData['otp_resent_at'])) {
            $now = time();
            $resentAt = (int) $resetData['otp_resent_at'];
            $diffInSeconds = $now - $resentAt;
            
            if ($diffInSeconds < 60) {
                $remaining = 60 - $diffInSeconds;
                return back()->with('error', "Silakan tunggu {$remaining} detik sebelum kirim ulang.");
            }
        }

        $otp = (string) rand(100000, 999999);
        
        $resetData['otp'] = Hash::make($otp);
        $resetData['otp_expires_at'] = now()->addMinutes(10)->timestamp;
        $resetData['otp_attempts'] = 0;
        $resetData['otp_resent_at'] = now()->timestamp;
        session(['reset_data' => $resetData]);

        try {
            $mailUser = (object) [
                'email' => $resetData['email'],
                'profile' => (object) ['nama_lengkap' => $resetData['email']]
            ];
            Mail::to($resetData['email'])->send(new OtpMail($otp, $mailUser));
            Log::info('OTP Reset baru dikirim ke: ' . $resetData['email'] . ' | OTP: ' . $otp);
            
            return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
        } catch (\Exception $e) {
            Log::error('Gagal kirim ulang OTP Reset: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim OTP. Silakan coba lagi.');
        }
    }
}
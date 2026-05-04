<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'email',
        'password',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'email_otp_expires_at' => 'datetime',
        ];
    }

    // ==========================================
    // RELASI
    // ==========================================
    
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function customerProfile(): HasOne
    {
        return $this->hasOne(CustomerProfile::class);
    }

    public function adminProfile(): HasOne
    {
        return $this->hasOne(AdminProfile::class);
    }

    // ==========================================
    // HELPER PROFILE
    // ==========================================

    public function getProfileAttribute()
    {
        if ($this->role->nama_role === 'customer') {
            return $this->customerProfile;
        }
        
        if (in_array($this->role->nama_role, ['admin', 'super_admin'])) {
            return $this->adminProfile;
        }
        
        return null;
    }

    // ==========================================
    // HELPER ROLE
    // ==========================================

    public function hasRole($roleName): bool
    {
        return $this->role->nama_role === $roleName;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role->nama_role, ['admin', 'super_admin']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role->nama_role === 'super_admin';
    }

    // ==========================================
    // HELPER VERIFIKASI
    // ==========================================

    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function getVerificationStatusAttribute(): string
    {
        return $this->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum Verifikasi';
    }

    public function getVerificationBadgeAttribute(): string
    {
        if ($this->hasVerifiedEmail()) {
            return '<span class="badge bg-success">✓ Terverifikasi</span>';
        }
        return '<span class="badge bg-warning">⚠ Belum Verifikasi</span>';
    }

    // ==========================================
    // OTP METHODS
    // ==========================================

    /**
     * Generate dan simpan OTP baru.
     * OTP lama otomatis hangus.
     */
    public function generateOtp(): string
    {
        $otp = (string) rand(100000, 999999);
        
        $this->email_otp = Hash::make($otp);
        $this->email_otp_expires_at = now()->addMinutes(10);
        $this->email_otp_attempts = 0;
        $this->save();
        
        return $otp;
    }

    /**
     * Verifikasi OTP.
     * Return true jika OTP benar & belum expired.
     */
    public function verifyOtp(string $otp): bool
    {
        // Cek expired
        if (!$this->email_otp_expires_at || now()->gt($this->email_otp_expires_at)) {
            return false;
        }

        // Cek kecocokan OTP
        if (!Hash::check($otp, $this->email_otp)) {
            $this->increment('email_otp_attempts');
            return false;
        }

        // OTP benar → tandai email verified
        $this->email_verified_at = now();
        $this->email_otp = null;
        $this->email_otp_expires_at = null;
        $this->email_otp_attempts = 0;
        $this->save();

        return true;
    }

    /**
     * Cek apakah user sudah bisa minta kirim ulang OTP.
     * Ada jeda 2 menit sejak OTP terakhir dibuat.
     */
    public function canResendOtp(): bool
    {
        if (!$this->email_otp_expires_at) {
            return true;
        }

        return $this->updated_at->diffInSeconds(now()) >= 120;
    }

    /**
     * Berapa detik lagi user bisa minta kirim ulang OTP.
     */
    public function resendOtpCooldown(): int
    {
        $remaining = 120 - $this->updated_at->diffInSeconds(now());
        return max(0, (int) $remaining);
    }

    /**
     * Cek apakah OTP sudah expired.
     */
    public function isOtpExpired(): bool
    {
        return $this->email_otp_expires_at && now()->gt($this->email_otp_expires_at);
    }

    // app/Models/User.php (tambahkan di bagian relasi)
    public function sellerProfile(): HasOne
    {   
        return $this->hasOne(SellerProfile::class);
    }

    public function isVerifiedSeller(): bool
    {
        return $this->sellerProfile && $this->sellerProfile->isApproved();
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
        ];
    }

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

    // Helper method untuk mendapatkan profil berdasarkan role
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

    // Helper method untuk mengecek role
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
}
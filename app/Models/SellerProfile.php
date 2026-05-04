<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'ktp_image',
        'selfie_image',
        'no_hp',
        'rekening',
        'status',
        'reject_reason',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Helper methods
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => '<span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">⏳ Pending</span>',
            'approved' => '<span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">✅ Disetujui</span>',
            'rejected' => '<span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">❌ Ditolak</span>',
            default => '<span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">Unknown</span>',
        };
    }
}
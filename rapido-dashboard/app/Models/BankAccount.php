<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankAccount extends Model
{
    use HasFactory;

    protected $attributes = [
        'is_verified' => false,
        'status' => 'pending',
    ];

    protected $fillable = [
        'driver_id',
        'bank_name',
        'account_number',
        'ifsc_code',
        'is_primary',
        'is_verified',
        'status',
        'rejection_reason',
        'actioned_by',
        'actioned_at',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'is_verified' => 'boolean',
        'actioned_at' => 'datetime',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function actionedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actioned_by');
    }

    public function cashoutRequests(): HasMany
    {
        return $this->hasMany(CashoutRequest::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending' && ! (bool) $this->is_verified;
    }

    public function isVerified(): bool
    {
        if ($this->status === 'rejected') {
            return false;
        }

        return $this->status === 'verified' || (bool) $this->is_verified;
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getMaskedAccountNumberAttribute(): string
    {
        return '••••••••' . substr($this->account_number, -4);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}


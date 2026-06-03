<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class License extends Model
{
    /** @use HasFactory<\Database\Factories\LicenseFactory> */
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id',
        'order_id',
        'product_id',
        'license_key',
        'account_numbers',
        'broker_servers',
        'activated_at',
        'last_seen_at',
        'expires_at',
        'is_active',
        'is_built',
        'downloads_count',
    ];

    protected $casts = [
        'account_numbers' => 'array',
        'broker_servers' => 'array',
        'activated_at' => 'datetime',
        'last_seen_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'is_built' => 'boolean',
        'downloads_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function activations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LicenseActivation::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
}

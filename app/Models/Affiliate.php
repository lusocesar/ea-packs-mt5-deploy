<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Affiliate extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'commission_rate',
        'is_active',
        'paypal_email',
    ];

    protected $casts = [
        'commission_rate' => 'integer',
        'total_earnings_cents' => 'integer',
        'total_referrals' => 'integer',
        'balance_cents' => 'integer',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(AffiliateReferral::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function calculateCommission(int $priceCents): int
    {
        return (int) round($priceCents * ($this->commission_rate / 100));
    }

    public function addEarnings(int $commissionCents): void
    {
        DB::transaction(function () use ($commissionCents) {
            $this->increment('total_earnings_cents', $commissionCents);
            $this->increment('balance_cents', $commissionCents);
            $this->increment('total_referrals');
        });
    }

    public static function generateCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (self::where('code', $code)->exists());

        return $code;
    }
}

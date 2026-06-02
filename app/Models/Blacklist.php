<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Blacklist extends Model
{
    protected $fillable = [
        'type',
        'value',
        'reason',
        'banned_by',
        'banned_at',
    ];

    protected $casts = [
        'banned_at' => 'datetime',
    ];

    public function banner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'banned_by');
    }

    public static function isBanned(string $type, string $value): bool
    {
        return self::where('type', $type)
            ->where('value', $value)
            ->exists();
    }

    public static function check(array $values): ?array
    {
        foreach ($values as $type => $value) {
            if (empty($value)) continue;
            if (self::isBanned($type, $value)) {
                return [
                    'type' => $type,
                    'value' => $value,
                ];
            }
        }
        return null;
    }
}

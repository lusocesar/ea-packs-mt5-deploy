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

    public function bannedBy(): BelongsTo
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
        $types = [];
        $vals = [];

        foreach ($values as $type => $value) {
            if (! empty($value)) {
                $types[] = $type;
                $vals[] = $value;
            }
        }

        if (empty($types)) {
            return null;
        }

        $match = self::where(function ($query) use ($types, $vals) {
            foreach ($types as $i => $type) {
                $query->orWhere(function ($q) use ($type, $vals, $i) {
                    $q->where('type', $type)->where('value', $vals[$i]);
                });
            }
        })->first();

        if ($match) {
            return [
                'type' => $match->type,
                'value' => $match->value,
            ];
        }

        return null;
    }
}

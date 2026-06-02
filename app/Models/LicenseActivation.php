<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LicenseActivation extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'license_id',
        'account_number',
        'ip_address',
        'user_agent',
        'status',
    ];

    public function license(): BelongsTo
    {
        return $this->belongsTo(License::class);
    }
}

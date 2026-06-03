<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drop extends Model
{
    protected $fillable = [
        'name',
        'description',
        'drop_date',
        'file_path',
        'is_active',
    ];

    protected $casts = [
        'drop_date' => 'date',
        'is_active' => 'boolean',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageView extends Model
{
    /** @use HasFactory<\Database\Factories\PageViewFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'path', 'referrer', 'utm_source', 'utm_medium', 'utm_campaign',
        'user_agent', 'ip_address', 'user_id', 'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}

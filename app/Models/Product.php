<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
    protected $fillable = [
        'slug',
        'name_pt',
        'name_en',
        'name_es',
        'description_pt',
        'description_en',
        'description_es',
        'price_cents',
        'stripe_price_id',
        'bots',
        'is_active',
    ];

    protected $casts = [
        'bots' => 'array',
        'is_active' => 'boolean',
        'price_cents' => 'integer',
    ];

    public function getPriceFormattedAttribute(): string
    {
        return number_format($this->price_cents / 100, 2, ',', '.');
    }

    public function getPriceEurAttribute(): string
    {
        return '€' . number_format($this->price_cents / 100, 0);
    }

    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return match($locale) {
            'pt', 'pt-BR' => $this->name_pt,
            'es' => $this->name_es,
            default => $this->name_en,
        };
    }

    public function getLocalizedDescriptionAttribute(): string
    {
        $locale = app()->getLocale();
        return match($locale) {
            'pt', 'pt-BR' => $this->description_pt ?? '',
            'es' => $this->description_es ?? '',
            default => $this->description_en ?? '',
        };
    }

    public function orders(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Order::class);
    }
}

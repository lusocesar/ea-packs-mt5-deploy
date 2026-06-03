<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LicenseFactory extends Factory
{
    protected $model = \App\Models\License::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'order_id' => \App\Models\Order::factory(),
            'product_id' => \App\Models\Product::factory(),
            'license_key' => 'EAP-' . Str::upper(Str::random(16)),
            'account_numbers' => [],
            'broker_servers' => [],
            'is_active' => true,
            'is_built' => false,
        ];
    }
}

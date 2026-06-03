<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = \App\Models\Product::class;

    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'name_pt' => fake()->words(3, true),
            'name_en' => fake()->words(3, true),
            'name_es' => fake()->words(3, true),
            'description_pt' => fake()->paragraph(),
            'description_en' => fake()->paragraph(),
            'description_es' => fake()->paragraph(),
            'price_cents' => fake()->randomElement([9700, 14700, 19700]),
            'bots' => [],
            'is_active' => true,
        ];
    }
}

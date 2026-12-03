<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name'        => ucfirst(fake()->words(3, true)),
            'sku'         => strtoupper(fake()->unique()->bothify('SKU-####??')),
            'price'       => fake()->randomFloat(2, 50, 2000),
            'stock'       => fake()->numberBetween(0, 100),
            'description' => fake()->sentence(12),
            'is_active'   => true,
        ];
    }
}
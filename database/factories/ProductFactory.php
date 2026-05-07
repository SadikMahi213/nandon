<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->word() . ' Chicken',
            'sku' => 'SKU-' . fake()->unique()->numberBetween(1000, 9999),
            'product_type' => 'processed_chicken',
            'unit' => 'kg',
            'unit_price' => fake()->randomFloat(2, 100, 500),
            'cost_price' => fake()->randomFloat(2, 80, 400),
            'current_stock' => fake()->randomFloat(2, 50, 500),
            'minimum_stock' => 10,
            'is_active' => true,
        ];
    }
}

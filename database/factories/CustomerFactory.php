<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'code' => 'DLR-' . fake()->unique()->numberBetween(100, 999),
            'type' => 'dealer',
            'phone' => fake()->phoneNumber(),
            'district' => fake()->city(),
            'credit_limit' => fake()->randomFloat(2, 100000, 500000),
            'is_active' => true,
        ];
    }
}

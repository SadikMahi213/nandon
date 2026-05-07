<?php

namespace Database\Factories;

use App\Models\ProcessingBatch;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProcessingBatchFactory extends Factory
{
    protected $model = ProcessingBatch::class;

    public function definition(): array
    {
        return [
            'batch_number' => 'PB-' . now()->format('Ymd') . '-' . fake()->unique()->numberBetween(1000, 9999),
            'input_quantity' => fake()->randomFloat(2, 50, 500),
            'output_quantity' => fake()->randomFloat(2, 30, 400),
            'stage' => 'completed',
            'status' => 'completed',
        ];
    }
}

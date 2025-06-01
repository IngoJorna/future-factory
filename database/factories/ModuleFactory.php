<?php

namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    protected $model = Module::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->word,
            'type' => $this->faker->randomElement(['chassis', 'engine', 'wheel', 'steering', 'seat']),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'montage_time' => $this->faker->numberBetween(1, 24),
            'vehicle_type' => $this->faker->randomElement(['car', 'truck', 'bus']),
        ];
    }
} 
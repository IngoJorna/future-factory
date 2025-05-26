<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SteeringModuleSeeder extends Seeder
{
    public function run(): void
    {
        $steeringModules = [
            [
                'module_id' => 16, // Sport Steering Wheel
                'special_modifications' => 'Paddle Shifters',
                'shape' => 'rond',
            ],
            [
                'module_id' => 17, // Comfort Steering System
                'special_modifications' => null,
                'shape' => 'ovaal',
            ],
            [
                'module_id' => 18, // Premium Steering Control
                'special_modifications' => 'Heated Grip',
                'shape' => 'stadium',
            ],
            [
                'module_id' => 19, // Basic Steering Module
                'special_modifications' => null,
                'shape' => 'rond',
            ],
            [
                'module_id' => 20, // Luxury Steering System
                'special_modifications' => 'Touch Controls',
                'shape' => 'hexagon',
            ],
        ];

        foreach ($steeringModules as $steeringModule) {
            DB::table('steering_modules')->insert($steeringModule);
        }
    }
} 
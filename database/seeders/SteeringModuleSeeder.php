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
            [
                'module_id' => 56, // Racing Steering Wheel
                'special_modifications' => 'Quick Release',
                'shape' => 'rond',
            ],
            [
                'module_id' => 57, // Ergonomic Steering
                'special_modifications' => 'Memory Foam Grip',
                'shape' => 'ovaal',
            ],
            [
                'module_id' => 58, // Smart Steering System
                'special_modifications' => 'Voice Control',
                'shape' => 'stadium',
            ],
            [
                'module_id' => 59, // Compact Steering
                'special_modifications' => null,
                'shape' => 'rond',
            ],
            [
                'module_id' => 60, // Premium Sport
                'special_modifications' => 'LED Display',
                'shape' => 'hexagon',
            ],
            [
                'module_id' => 61, // Urban Steering
                'special_modifications' => 'Collapsible',
                'shape' => 'rond',
            ],
            [
                'module_id' => 62, // Luxury Comfort
                'special_modifications' => 'Massage Function',
                'shape' => 'ovaal',
            ],
            [
                'module_id' => 63, // Performance Control
                'special_modifications' => 'Alcantara Wrap',
                'shape' => 'stadium',
            ],
            [
                'module_id' => 64, // Basic Urban
                'special_modifications' => null,
                'shape' => 'rond',
            ],
            [
                'module_id' => 65, // Premium Urban
                'special_modifications' => 'Haptic Feedback',
                'shape' => 'hexagon',
            ],
            [
                'module_id' => 66, // Sport Compact
                'special_modifications' => 'Carbon Fiber',
                'shape' => 'rond',
            ],
            [
                'module_id' => 67, // Comfort Plus
                'special_modifications' => 'Heated & Cooled',
                'shape' => 'ovaal',
            ],
            [
                'module_id' => 68, // Smart Urban
                'special_modifications' => 'Gesture Control',
                'shape' => 'stadium',
            ],
            [
                'module_id' => 69, // Basic Sport
                'special_modifications' => null,
                'shape' => 'rond',
            ],
            [
                'module_id' => 70, // Luxury Sport
                'special_modifications' => 'Leather Wrap',
                'shape' => 'hexagon',
            ],
        ];

        foreach ($steeringModules as $steeringModule) {
            DB::table('steering_modules')->insert($steeringModule);
        }
    }
} 
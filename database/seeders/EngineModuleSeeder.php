<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EngineModuleSeeder extends Seeder
{
    public function run(): void
    {
        $engineModules = [
            [
                'module_id' => 6, // Compact Hydrogen Engine
                'type' => 'waterstof',
                'power' => 75,
            ],
            [
                'module_id' => 7, // Electric City Engine
                'type' => 'elektriciteit',
                'power' => 60,
            ],
            [
                'module_id' => 8, // High-Performance Hydrogen
                'type' => 'waterstof',
                'power' => 350,
            ],
            [
                'module_id' => 9, // Electric Long-Range
                'type' => 'elektriciteit',
                'power' => 250,
            ],
            [
                'module_id' => 10, // Commercial Hydrogen Engine
                'type' => 'waterstof',
                'power' => 500,
            ],
            [
                'module_id' => 41, // Urban Electric Scooter
                'type' => 'elektriciteit',
                'power' => 15,
            ],
            [
                'module_id' => 42, // Mid-Range Hydrogen
                'type' => 'waterstof',
                'power' => 150,
            ],
            [
                'module_id' => 43, // Performance Electric
                'type' => 'elektriciteit',
                'power' => 400,
            ],
            [
                'module_id' => 44, // Heavy-Duty Hydrogen
                'type' => 'waterstof',
                'power' => 600,
            ],
            [
                'module_id' => 45, // City Electric
                'type' => 'elektriciteit',
                'power' => 100,
            ],
            [
                'module_id' => 46, // Compact Electric
                'type' => 'elektriciteit',
                'power' => 80,
            ],
            [
                'module_id' => 47, // High-Efficiency Hydrogen
                'type' => 'waterstof',
                'power' => 200,
            ],
            [
                'module_id' => 48, // Urban Electric
                'type' => 'elektriciteit',
                'power' => 120,
            ],
            [
                'module_id' => 49, // Commercial Electric
                'type' => 'elektriciteit',
                'power' => 450,
            ],
            [
                'module_id' => 50, // Industrial Hydrogen
                'type' => 'waterstof',
                'power' => 700,
            ],
            [
                'module_id' => 51, // Light Electric
                'type' => 'elektriciteit',
                'power' => 45,
            ],
            [
                'module_id' => 52, // Medium Hydrogen
                'type' => 'waterstof',
                'power' => 250,
            ],
            [
                'module_id' => 53, // High-Performance Electric
                'type' => 'elektriciteit',
                'power' => 350,
            ],
            [
                'module_id' => 54, // Heavy Hydrogen
                'type' => 'waterstof',
                'power' => 550,
            ],
            [
                'module_id' => 55, // Ultra-Efficient Electric
                'type' => 'elektriciteit',
                'power' => 180,
            ],
        ];

        foreach ($engineModules as $engineModule) {
            DB::table('engine_modules')->insert($engineModule);
        }
    }
} 
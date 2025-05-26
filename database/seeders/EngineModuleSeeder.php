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
        ];

        foreach ($engineModules as $engineModule) {
            DB::table('engine_modules')->insert($engineModule);
        }
    }
} 
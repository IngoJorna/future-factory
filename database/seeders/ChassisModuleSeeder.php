<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChassisModuleSeeder extends Seeder
{
    public function run(): void
    {
        $chassisModules = [
            [
                'module_id' => 1, // Compact Step Chassis
                'wheel_amount' => 2,
                'vehicle_type' => 'step',
                'width' => 0.8,
                'height' => 1.2,
                'length' => 1.8,
            ],
            [
                'module_id' => 2, // Family Car Chassis
                'wheel_amount' => 4,
                'vehicle_type' => 'personenauto',
                'width' => 1.8,
                'height' => 1.5,
                'length' => 4.5,
            ],
            [
                'module_id' => 3, // Truck Chassis
                'wheel_amount' => 6,
                'vehicle_type' => 'vrachtwagen',
                'width' => 2.5,
                'height' => 2.8,
                'length' => 7.5,
            ],
            [
                'module_id' => 4, // Scooter Chassis
                'wheel_amount' => 2,
                'vehicle_type' => 'scooter',
                'width' => 0.7,
                'height' => 1.1,
                'length' => 1.9,
            ],
            [
                'module_id' => 5, // Bus Chassis
                'wheel_amount' => 6,
                'vehicle_type' => 'bus',
                'width' => 2.4,
                'height' => 3.0,
                'length' => 12.0,
            ],
        ];

        foreach ($chassisModules as $chassisModule) {
            DB::table('chassis_modules')->insert($chassisModule);
        }
    }
} 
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
            [
                'module_id' => 71, // Compact City Car
                'wheel_amount' => 4,
                'vehicle_type' => 'personenauto',
                'width' => 1.6,
                'height' => 1.4,
                'length' => 3.8,
            ],
            [
                'module_id' => 72, // Electric Scooter
                'wheel_amount' => 2,
                'vehicle_type' => 'scooter',
                'width' => 0.75,
                'height' => 1.15,
                'length' => 1.95,
            ],
            [
                'module_id' => 73, // Delivery Truck
                'wheel_amount' => 6,
                'vehicle_type' => 'vrachtwagen',
                'width' => 2.3,
                'height' => 2.6,
                'length' => 6.8,
            ],
            [
                'module_id' => 74, // Mini Bus
                'wheel_amount' => 4,
                'vehicle_type' => 'bus',
                'width' => 2.0,
                'height' => 2.5,
                'length' => 8.0,
            ],
            [
                'module_id' => 75, // Compact Step
                'wheel_amount' => 2,
                'vehicle_type' => 'step',
                'width' => 0.75,
                'height' => 1.1,
                'length' => 1.7,
            ],
            [
                'module_id' => 76, // SUV Chassis
                'wheel_amount' => 4,
                'vehicle_type' => 'personenauto',
                'width' => 1.9,
                'height' => 1.7,
                'length' => 4.8,
            ],
            [
                'module_id' => 77, // Performance Scooter
                'wheel_amount' => 2,
                'vehicle_type' => 'scooter',
                'width' => 0.8,
                'height' => 1.2,
                'length' => 2.1,
            ],
            [
                'module_id' => 78, // Heavy Truck
                'wheel_amount' => 8,
                'vehicle_type' => 'vrachtwagen',
                'width' => 2.6,
                'height' => 3.0,
                'length' => 8.5,
            ],
            [
                'module_id' => 79, // Articulated Bus
                'wheel_amount' => 8,
                'vehicle_type' => 'bus',
                'width' => 2.5,
                'height' => 3.2,
                'length' => 18.0,
            ],
            [
                'module_id' => 80, // Cargo Step
                'wheel_amount' => 2,
                'vehicle_type' => 'step',
                'width' => 0.85,
                'height' => 1.3,
                'length' => 2.0,
            ],
            [
                'module_id' => 81, // Sports Car
                'wheel_amount' => 4,
                'vehicle_type' => 'personenauto',
                'width' => 1.9,
                'height' => 1.3,
                'length' => 4.6,
            ],
            [
                'module_id' => 82, // Urban Scooter
                'wheel_amount' => 2,
                'vehicle_type' => 'scooter',
                'width' => 0.72,
                'height' => 1.12,
                'length' => 1.85,
            ],
            [
                'module_id' => 83, // Light Truck
                'wheel_amount' => 4,
                'vehicle_type' => 'vrachtwagen',
                'width' => 2.2,
                'height' => 2.4,
                'length' => 5.5,
            ],
            [
                'module_id' => 84, // Shuttle Bus
                'wheel_amount' => 6,
                'vehicle_type' => 'bus',
                'width' => 2.3,
                'height' => 2.8,
                'length' => 10.0,
            ],
            [
                'module_id' => 85, // Utility Step
                'wheel_amount' => 2,
                'vehicle_type' => 'step',
                'width' => 0.82,
                'height' => 1.25,
                'length' => 1.9,
            ],
        ];

        foreach ($chassisModules as $chassisModule) {
            DB::table('chassis_modules')->insert($chassisModule);
        }
    }
} 
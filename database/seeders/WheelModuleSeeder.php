<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WheelModuleSeeder extends Seeder
{
    public function run(): void
    {
        $wheelModules = [
            [
                'module_id' => 11, // All-Season City Wheels
                'wheel_type' => 'allseason',
                'diameter' => 16,
                'amount' => 4,
                'compatible_chassis' => json_encode([2, 4]), // Family Car and Scooter
            ],
            [
                'module_id' => 12, // Winter Performance Set
                'wheel_type' => 'winter',
                'diameter' => 17,
                'amount' => 4,
                'compatible_chassis' => json_encode([2]), // Family Car
            ],
            [
                'module_id' => 13, // Summer Sport Wheels
                'wheel_type' => 'zomer',
                'diameter' => 18,
                'amount' => 4,
                'compatible_chassis' => json_encode([2]), // Family Car
            ],
            [
                'module_id' => 14, // Heavy-Duty All-Season
                'wheel_type' => 'allseason',
                'diameter' => 22,
                'amount' => 6,
                'compatible_chassis' => json_encode([3, 5]), // Truck and Bus
            ],
            [
                'module_id' => 15, // Premium Winter Set
                'wheel_type' => 'winter',
                'diameter' => 19,
                'amount' => 4,
                'compatible_chassis' => json_encode([2]), // Family Car
            ],
            [
                'module_id' => 16, // Off-Road All-Terrain
                'wheel_type' => 'offroad',
                'diameter' => 20,
                'amount' => 4,
                'compatible_chassis' => json_encode([2, 3]), // Family Car and Truck
            ],
            [
                'module_id' => 17, // Urban Commuter Set
                'wheel_type' => 'allseason',
                'diameter' => 15,
                'amount' => 4,
                'compatible_chassis' => json_encode([4]), // Scooter
            ],
            [
                'module_id' => 18, // Performance Track Wheels
                'wheel_type' => 'zomer',
                'diameter' => 20,
                'amount' => 4,
                'compatible_chassis' => json_encode([2]), // Family Car
            ],
            [
                'module_id' => 19, // Heavy Load Winter Set
                'wheel_type' => 'winter',
                'diameter' => 21,
                'amount' => 6,
                'compatible_chassis' => json_encode([3]), // Truck
            ],
            [
                'module_id' => 20, // City Bus All-Season
                'wheel_type' => 'allseason',
                'diameter' => 24,
                'amount' => 6,
                'compatible_chassis' => json_encode([5]), // Bus
            ],
            [
                'module_id' => 21, // Eco-Friendly City Wheels
                'wheel_type' => 'allseason',
                'diameter' => 17,
                'amount' => 4,
                'compatible_chassis' => json_encode([2, 4]), // Family Car and Scooter
            ],
            [
                'module_id' => 22, // Premium Summer Performance
                'wheel_type' => 'zomer',
                'diameter' => 19,
                'amount' => 4,
                'compatible_chassis' => json_encode([2]), // Family Car
            ],
            [
                'module_id' => 23, // Heavy-Duty Winter Set
                'wheel_type' => 'winter',
                'diameter' => 23,
                'amount' => 6,
                'compatible_chassis' => json_encode([3, 5]), // Truck and Bus
            ],
            [
                'module_id' => 24, // Urban Scooter Set
                'wheel_type' => 'allseason',
                'diameter' => 14,
                'amount' => 2,
                'compatible_chassis' => json_encode([4]), // Scooter
            ],
            [
                'module_id' => 25, // Luxury Touring Set
                'wheel_type' => 'allseason',
                'diameter' => 18,
                'amount' => 4,
                'compatible_chassis' => json_encode([2]), // Family Car
            ],
            [
                'module_id' => 26, // Extreme Off-Road
                'wheel_type' => 'offroad',
                'diameter' => 22,
                'amount' => 4,
                'compatible_chassis' => json_encode([3]), // Truck
            ],
            [
                'module_id' => 27, // City Bus Winter Set
                'wheel_type' => 'winter',
                'diameter' => 25,
                'amount' => 6,
                'compatible_chassis' => json_encode([5]), // Bus
            ],
            [
                'module_id' => 28, // Sport Compact Set
                'wheel_type' => 'zomer',
                'diameter' => 17,
                'amount' => 4,
                'compatible_chassis' => json_encode([2, 4]), // Family Car and Scooter
            ],
            [
                'module_id' => 29, // All-Weather Touring
                'wheel_type' => 'allseason',
                'diameter' => 19,
                'amount' => 4,
                'compatible_chassis' => json_encode([2]), // Family Car
            ],
            [
                'module_id' => 30, // Heavy Transport Set
                'wheel_type' => 'allseason',
                'diameter' => 23,
                'amount' => 6,
                'compatible_chassis' => json_encode([3, 5]), // Truck and Bus
            ],
        ];

        foreach ($wheelModules as $wheelModule) {
            DB::table('wheel_modules')->insert($wheelModule);
        }
    }
} 
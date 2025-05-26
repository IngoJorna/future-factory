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
        ];

        foreach ($wheelModules as $wheelModule) {
            DB::table('wheel_modules')->insert($wheelModule);
        }
    }
} 
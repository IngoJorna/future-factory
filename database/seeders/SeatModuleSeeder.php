<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeatModuleSeeder extends Seeder
{
    public function run(): void
    {
        $seatModules = [
            [
                'module_id' => 21, // Comfort Leather Seats
                'amount' => 5,
                'material' => 'leer',
            ],
            [
                'module_id' => 22, // Basic Fabric Seats
                'amount' => 5,
                'material' => 'stof',
            ],
            [
                'module_id' => 23, // Premium Sheepskin Seats
                'amount' => 4,
                'material' => 'schapenvacht',
            ],
            [
                'module_id' => 24, // Synthetic Leather Set
                'amount' => 5,
                'material' => 'kunstleer',
            ],
            [
                'module_id' => 25, // Metal Racing Seats
                'amount' => 2,
                'material' => 'metaal',
            ],
        ];

        foreach ($seatModules as $seatModule) {
            DB::table('seat_modules')->insert($seatModule);
        }
    }
} 
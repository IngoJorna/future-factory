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
            [
                'module_id' => 26, // Memory Foam Seats
                'amount' => 4,
                'material' => 'schuim',
            ],
            [
                'module_id' => 27, // Alcantara Sport Seats
                'amount' => 2,
                'material' => 'alcantara',
            ],
            [
                'module_id' => 28, // Heated Leather Seats
                'amount' => 4,
                'material' => 'leer',
            ],
            [
                'module_id' => 29, // Waterproof Marine Seats
                'amount' => 6,
                'material' => 'vinyl',
            ],
            [
                'module_id' => 30, // Carbon Fiber Bucket Seats
                'amount' => 2,
                'material' => 'koolstofvezel',
            ],
            [
                'module_id' => 31, // Velvet Luxury Seats
                'amount' => 4,
                'material' => 'fluweel',
            ],
            [
                'module_id' => 32, // Mesh Sport Seats
                'amount' => 2,
                'material' => 'gaas',
            ],
            [
                'module_id' => 33, // Bamboo Fiber Seats
                'amount' => 4,
                'material' => 'bamboe',
            ],
            [
                'module_id' => 34, // Recycled Fabric Seats
                'amount' => 5,
                'material' => 'gerecycled_stof',
            ],
            [
                'module_id' => 35, // Premium Nappa Leather
                'amount' => 4,
                'material' => 'nappa_leer',
            ],
            [
                'module_id' => 36, // Microfiber Seats
                'amount' => 5,
                'material' => 'microvezel',
            ],
            [
                'module_id' => 37, // Titanium Frame Seats
                'amount' => 2,
                'material' => 'titanium',
            ],
            [
                'module_id' => 38, // Hybrid Fabric Seats
                'amount' => 4,
                'material' => 'hybride_stof',
            ],
            [
                'module_id' => 39, // Premium Suede Seats
                'amount' => 4,
                'material' => 'suede',
            ],
            [
                'module_id' => 40, // Eco-Friendly Seats
                'amount' => 5,
                'material' => 'eco_vriendelijk',
            ],
        ];

        foreach ($seatModules as $seatModule) {
            DB::table('seat_modules')->insert($seatModule);
        }
    }
} 
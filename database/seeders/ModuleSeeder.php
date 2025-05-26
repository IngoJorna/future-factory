<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            // Chassis modules
            [
                'name' => 'Compact Step Chassis',
                'image' => null,
                'price' => 2999.99,
                'montage_time' => 120,
                'type' => 'chassis',
            ],
            [
                'name' => 'Family Car Chassis',
                'image' => null,
                'price' => 4999.99,
                'montage_time' => 180,
                'type' => 'chassis',
            ],
            [
                'name' => 'Truck Chassis',
                'image' => null,
                'price' => 8999.99,
                'montage_time' => 240,
                'type' => 'chassis',
            ],
            [
                'name' => 'Scooter Chassis',
                'image' => null,
                'price' => 1999.99,
                'montage_time' => 90,
                'type' => 'chassis',
            ],
            [
                'name' => 'Bus Chassis',
                'image' => null,
                'price' => 12999.99,
                'montage_time' => 300,
                'type' => 'chassis',
            ],

            // Engine modules
            [
                'name' => 'Compact Hydrogen Engine',
                'image' => null,
                'price' => 3999.99,
                'montage_time' => 150,
                'type' => 'engine',
            ],
            [
                'name' => 'Electric City Engine',
                'image' => null,
                'price' => 3499.99,
                'montage_time' => 120,
                'type' => 'engine',
            ],
            [
                'name' => 'High-Performance Hydrogen',
                'image' => null,
                'price' => 7999.99,
                'montage_time' => 180,
                'type' => 'engine',
            ],
            [
                'name' => 'Electric Long-Range',
                'image' => null,
                'price' => 5999.99,
                'montage_time' => 160,
                'type' => 'engine',
            ],
            [
                'name' => 'Commercial Hydrogen Engine',
                'image' => null,
                'price' => 9999.99,
                'montage_time' => 200,
                'type' => 'engine',
            ],

            // Wheel modules
            [
                'name' => 'All-Season City Wheels',
                'image' => null,
                'price' => 799.99,
                'montage_time' => 60,
                'type' => 'wheel',
            ],
            [
                'name' => 'Winter Performance Set',
                'image' => null,
                'price' => 999.99,
                'montage_time' => 75,
                'type' => 'wheel',
            ],
            [
                'name' => 'Summer Sport Wheels',
                'image' => null,
                'price' => 899.99,
                'montage_time' => 65,
                'type' => 'wheel',
            ],
            [
                'name' => 'Heavy-Duty All-Season',
                'image' => null,
                'price' => 1499.99,
                'montage_time' => 90,
                'type' => 'wheel',
            ],
            [
                'name' => 'Premium Winter Set',
                'image' => null,
                'price' => 1299.99,
                'montage_time' => 80,
                'type' => 'wheel',
            ],

            // Steering modules
            [
                'name' => 'Sport Steering Wheel',
                'image' => null,
                'price' => 499.99,
                'montage_time' => 45,
                'type' => 'steering',
            ],
            [
                'name' => 'Comfort Steering System',
                'image' => null,
                'price' => 599.99,
                'montage_time' => 50,
                'type' => 'steering',
            ],
            [
                'name' => 'Premium Steering Control',
                'image' => null,
                'price' => 799.99,
                'montage_time' => 55,
                'type' => 'steering',
            ],
            [
                'name' => 'Basic Steering Module',
                'image' => null,
                'price' => 399.99,
                'montage_time' => 40,
                'type' => 'steering',
            ],
            [
                'name' => 'Luxury Steering System',
                'image' => null,
                'price' => 899.99,
                'montage_time' => 60,
                'type' => 'steering',
            ],

            // Seat modules
            [
                'name' => 'Comfort Leather Seats',
                'image' => null,
                'price' => 1299.99,
                'montage_time' => 90,
                'type' => 'seat',
            ],
            [
                'name' => 'Basic Fabric Seats',
                'image' => null,
                'price' => 599.99,
                'montage_time' => 60,
                'type' => 'seat',
            ],
            [
                'name' => 'Premium Sheepskin Seats',
                'image' => null,
                'price' => 1999.99,
                'montage_time' => 120,
                'type' => 'seat',
            ],
            [
                'name' => 'Synthetic Leather Set',
                'image' => null,
                'price' => 899.99,
                'montage_time' => 75,
                'type' => 'seat',
            ],
            [
                'name' => 'Metal Racing Seats',
                'image' => null,
                'price' => 1499.99,
                'montage_time' => 100,
                'type' => 'seat',
            ],
        ];

        foreach ($modules as $module) {
            DB::table('modules')->insert($module);
        }
    }
} 
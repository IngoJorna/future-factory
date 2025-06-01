<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing modules
        DB::table('modules')->truncate();

        $modules = [
            // Chassis modules (IDs 1-5)
            [
                'id' => 1,
                'name' => 'Compact Step Chassis',
                'image' => null,
                'price' => 2999.99,
                'montage_time' => 120,
                'type' => 'chassis',
                'vehicle_type' => 'step',
            ],
            [
                'id' => 2,
                'name' => 'Family Car Chassis',
                'image' => null,
                'price' => 4999.99,
                'montage_time' => 180,
                'type' => 'chassis',
                'vehicle_type' => 'personenauto',
            ],
            [
                'id' => 3,
                'name' => 'Truck Chassis',
                'image' => null,
                'price' => 8999.99,
                'montage_time' => 240,
                'type' => 'chassis',
                'vehicle_type' => 'vrachtwagen',
            ],
            [
                'id' => 4,
                'name' => 'Scooter Chassis',
                'image' => null,
                'price' => 1999.99,
                'montage_time' => 90,
                'type' => 'chassis',
                'vehicle_type' => 'scooter',
            ],
            [
                'id' => 5,
                'name' => 'Bus Chassis',
                'image' => null,
                'price' => 12999.99,
                'montage_time' => 300,
                'type' => 'chassis',
                'vehicle_type' => 'bus',
            ],

            // Engine modules (IDs 6-10)
            [
                'id' => 6,
                'name' => 'Compact Hydrogen Engine',
                'image' => null,
                'price' => 3999.99,
                'montage_time' => 150,
                'type' => 'engine',
                'vehicle_type' => 'personenauto',
            ],
            [
                'id' => 7,
                'name' => 'Electric City Engine',
                'image' => null,
                'price' => 3499.99,
                'montage_time' => 120,
                'type' => 'engine',
                'vehicle_type' => 'personenauto',
            ],
            [
                'id' => 8,
                'name' => 'High-Performance Hydrogen',
                'image' => null,
                'price' => 7999.99,
                'montage_time' => 180,
                'type' => 'engine',
                'vehicle_type' => 'personenauto',
            ],
            [
                'id' => 9,
                'name' => 'Electric Scooter Motor',
                'image' => null,
                'price' => 1999.99,
                'montage_time' => 90,
                'type' => 'engine',
                'vehicle_type' => 'scooter',
            ],
            [
                'id' => 10,
                'name' => 'Commercial Hydrogen Engine',
                'image' => null,
                'price' => 9999.99,
                'montage_time' => 240,
                'type' => 'engine',
                'vehicle_type' => 'vrachtwagen',
            ],

            // Wheel modules (IDs 11-15)
            [
                'id' => 11,
                'name' => 'All-Season City Wheels',
                'image' => null,
                'price' => 999.99,
                'montage_time' => 60,
                'type' => 'wheel',
                'vehicle_type' => 'personenauto',
            ],
            [
                'id' => 12,
                'name' => 'Sport Performance Wheels',
                'image' => null,
                'price' => 1499.99,
                'montage_time' => 60,
                'type' => 'wheel',
                'vehicle_type' => 'personenauto',
            ],
            [
                'id' => 13,
                'name' => 'Summer Sport Wheels',
                'image' => null,
                'price' => 1299.99,
                'montage_time' => 60,
                'type' => 'wheel',
                'vehicle_type' => 'personenauto',
            ],
            [
                'id' => 14,
                'name' => 'Heavy-Duty All-Season',
                'image' => null,
                'price' => 1999.99,
                'montage_time' => 90,
                'type' => 'wheel',
                'vehicle_type' => 'vrachtwagen',
            ],
            [
                'id' => 15,
                'name' => 'Scooter Wheels',
                'image' => null,
                'price' => 499.99,
                'montage_time' => 30,
                'type' => 'wheel',
                'vehicle_type' => 'scooter',
            ],

            // Steering modules (IDs 16-20)
            [
                'id' => 16,
                'name' => 'Sport Steering Wheel',
                'image' => null,
                'price' => 799.99,
                'montage_time' => 45,
                'type' => 'steering',
                'vehicle_type' => 'scooter',
            ],
            [
                'id' => 17,
                'name' => 'Comfort Steering System',
                'image' => null,
                'price' => 1299.99,
                'montage_time' => 60,
                'type' => 'steering',
                'vehicle_type' => 'personenauto',
            ],
            [
                'id' => 18,
                'name' => 'Premium Steering Control',
                'image' => null,
                'price' => 1999.99,
                'montage_time' => 90,
                'type' => 'steering',
                'vehicle_type' => 'vrachtwagen',
            ],
            [
                'id' => 19,
                'name' => 'Bus Steering System',
                'image' => null,
                'price' => 2499.99,
                'montage_time' => 120,
                'type' => 'steering',
                'vehicle_type' => 'bus',
            ],
            [
                'id' => 20,
                'name' => 'Luxury Steering System',
                'image' => null,
                'price' => 1799.99,
                'montage_time' => 75,
                'type' => 'steering',
                'vehicle_type' => 'personenauto',
            ],

            // Seat modules (IDs 21-25)
            [
                'id' => 21,
                'name' => 'Comfort Leather Seats',
                'image' => null,
                'price' => 1999.99,
                'montage_time' => 60,
                'type' => 'seat',
                'vehicle_type' => 'personenauto',
            ],
            [
                'id' => 22,
                'name' => 'Basic Fabric Seats',
                'image' => null,
                'price' => 799.99,
                'montage_time' => 45,
                'type' => 'seat',
                'vehicle_type' => 'personenauto',
            ],
            [
                'id' => 23,
                'name' => 'Bus Seats',
                'image' => null,
                'price' => 2999.99,
                'montage_time' => 120,
                'type' => 'seat',
                'vehicle_type' => 'bus',
            ],
            [
                'id' => 24,
                'name' => 'Synthetic Leather Set',
                'image' => null,
                'price' => 1499.99,
                'montage_time' => 60,
                'type' => 'seat',
                'vehicle_type' => 'vrachtwagen',
            ],
            [
                'id' => 25,
                'name' => 'Metal Racing Seats',
                'image' => null,
                'price' => 999.99,
                'montage_time' => 45,
                'type' => 'seat',
                'vehicle_type' => 'scooter',
            ],
        ];

        foreach ($modules as $module) {
            DB::table('modules')->insert($module);
        }
    }
} 
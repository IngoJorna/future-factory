<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        // Get the test customer
        $customer = DB::table('users')->where('role', 'klant')->first();

        $vehicles = [
            [
                'name' => 'City Cruiser',
                'user_id' => $customer->id,
                'chassis_module_id' => 2, // Family Car Chassis
                'engine_module_id' => 7, // Electric City Engine
                'wheel_module_id' => 11, // All-Season City Wheels
                'steering_module_id' => 17, // Comfort Steering System
                'seat_module_id' => 22, // Basic Fabric Seats
            ],
            [
                'name' => 'Luxury Sedan',
                'user_id' => $customer->id,
                'chassis_module_id' => 2, // Family Car Chassis
                'engine_module_id' => 8, // High-Performance Hydrogen
                'wheel_module_id' => 13, // Summer Sport Wheels
                'steering_module_id' => 20, // Luxury Steering System
                'seat_module_id' => 21, // Comfort Leather Seats
            ],
            [
                'name' => 'Delivery Truck',
                'user_id' => $customer->id,
                'chassis_module_id' => 3, // Truck Chassis
                'engine_module_id' => 10, // Commercial Hydrogen Engine
                'wheel_module_id' => 14, // Heavy-Duty All-Season
                'steering_module_id' => 18, // Premium Steering Control
                'seat_module_id' => 24, // Synthetic Leather Set
            ],
            [
                'name' => 'City Bus',
                'user_id' => $customer->id,
                'chassis_module_id' => 5, // Bus Chassis
                'engine_module_id' => 10, // Commercial Hydrogen Engine
                'wheel_module_id' => 14, // Heavy-Duty All-Season
                'steering_module_id' => 18, // Premium Steering Control
                'seat_module_id' => 22, // Basic Fabric Seats
            ],
            [
                'name' => 'Sport Scooter',
                'user_id' => $customer->id,
                'chassis_module_id' => 4, // Scooter Chassis
                'engine_module_id' => 6, // Compact Hydrogen Engine
                'wheel_module_id' => 11, // All-Season City Wheels
                'steering_module_id' => 16, // Sport Steering Wheel
                'seat_module_id' => 25, // Metal Racing Seats
            ],
        ];

        foreach ($vehicles as $vehicle) {
            DB::table('vehicles')->insert($vehicle);
        }
    }
} 
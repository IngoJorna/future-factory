<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            ModuleSeeder::class,
            ChassisModuleSeeder::class,
            EngineModuleSeeder::class,
            WheelModuleSeeder::class,
            SteeringModuleSeeder::class,
            SeatModuleSeeder::class,
            VehicleSeeder::class,
        ]);
    }
}
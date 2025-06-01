<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();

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

        // Re-enable foreign key checks
        Schema::enableForeignKeyConstraints();
    }
}
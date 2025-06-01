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
            // First create base modules
            ModuleSeeder::class,
            // Then create specific module types
            ChassisModuleSeeder::class,
            EngineModuleSeeder::class,
            WheelModuleSeeder::class,
            SteeringModuleSeeder::class,
            SeatModuleSeeder::class,
            // Finally create vehicles that reference the modules
            VehicleSeeder::class,
        ]);

        // Re-enable foreign key checks
        Schema::enableForeignKeyConstraints();
    }
}
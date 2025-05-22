<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Test user for Monteur role
        User::create([
            'name' => 'Test Monteur',
            'email' => 'monteur@test.com',
            'password' => Hash::make('password123'),
            'role' => 'monteur',
        ]);

        // Test user for Planner role
        User::create([
            'name' => 'Test Planner',
            'email' => 'planner@test.com',
            'password' => Hash::make('password123'),
            'role' => 'planner',
        ]);

        // Test user for Klant role
        User::create([
            'name' => 'Test Klant',
            'email' => 'klant@test.com',
            'password' => Hash::make('password123'),
            'role' => 'klant',
        ]);

        // Test user for Inkoper role
        User::create([
            'name' => 'Test Inkoper',
            'email' => 'inkoper@test.com',
            'password' => Hash::make('password123'),
            'role' => 'inkoper',
        ]);
    }
}
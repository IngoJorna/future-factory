<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Test Monteur',
            'email' => 'monteur@test.com',
            'password' => Hash::make('password123'),
            'role' => 'monteur',
        ]);

        User::create([
            'name' => 'Test Planner',
            'email' => 'planner@test.com',
            'password' => Hash::make('password123'),
            'role' => 'planner',
        ]);

        User::create([
            'name' => 'Test Klant',
            'email' => 'klant@test.com',
            'password' => Hash::make('password123'),
            'role' => 'klant',
        ]);

        User::create([
            'name' => 'Test Inkoper',
            'email' => 'inkoper@test.com',
            'password' => Hash::make('password123'),
            'role' => 'inkoper',
        ]);
    }
}
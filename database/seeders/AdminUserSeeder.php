<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Manager Operasional
        User::updateOrCreate(
            ['email' => 'mo@example.com'],
            [
                'name' => 'Manager Operasional',
                'password' => Hash::make('password'),
                'role' => 'mo',
            ]
        );

        // General Manager
        User::updateOrCreate(
            ['email' => 'gm@example.com'],
            [
                'name' => 'General Manager',
                'password' => Hash::make('password'),
                'role' => 'gm',
            ]
        );
        User::updateOrCreate(
            ['email' => 'spv@example.com'],
            [
                'name' => 'Supervisor',
                'password' => Hash::make('password'),
                'role' => 'spv',
            ]
        );
    }
}

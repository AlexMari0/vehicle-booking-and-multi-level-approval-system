<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'level' => null,
            'location_id' => 1,
        ]);

        User::create([
            'name' => 'Supervisor Ahmad Hidayat',
            'email' => 'approver1@example.com',
            'password' => Hash::make('password'),
            'role' => 'approver',
            'level' => 1,
            'location_id' => 1,
        ]);

        User::create([
            'name' => 'Office Head Budi Santoso',
            'email' => 'approver2@example.com',
            'password' => Hash::make('password'),
            'role' => 'approver',
            'level' => 2,
            'location_id' => 1,
        ]);
        
        // Create users for drivers
        User::create([
            'name' => 'Driver John Doe',
            'email' => 'driver1@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin', // drivers don't have dashboard access in this simple version, but let's just make them admin or leave role default
            'level' => null,
            'location_id' => 1,
        ]);

        User::create([
            'name' => 'Driver Jane Smith',
            'email' => 'driver2@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'level' => null,
            'location_id' => 2,
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin Kasir',
            'email' => 'admin@kasir.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Kasir users
        User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir1@kasir.local',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Kasir 2',
            'email' => 'kasir2@kasir.local',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'is_active' => true,
        ]);
    }
}
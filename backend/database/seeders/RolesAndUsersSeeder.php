<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@igmcolombia.com'],
            [
                'name' => 'Administrador Sistema',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'phone' => '+57 300 123 4567',
                'role_approved' => true,
                'role_approved_at' => now(),
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'employee@igmcolombia.com'],
            [
                'name' => 'Juan Pérez Empleado',
                'password' => Hash::make('Employee123!'),
                'role' => 'employee',
                'phone' => '+57 300 234 5678',
                'role_approved' => true,
                'role_approved_at' => now(),
                'is_active' => true,
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        \App\Models\User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrador',
                'password' => \Hash::make('admin123'),
                'phone' => '+57 300 123 4567',
                'role' => 'admin',
                'is_active' => true,
                'role_approved' => true,
                'role_approved_at' => now(),
            ]
        );

        // Create test users with different roles
        $testUsers = [
            [
                'name' => 'Juan Pérez',
                'email' => 'juan.employee@test.com',
                'role' => 'employee',
                'phone' => '+57 300 111 1111',
            ],
            [
                'name' => 'María González',
                'email' => 'maria.accountant@test.com',
                'role' => 'accountant',
                'phone' => '+57 300 222 2222',
            ],
            [
                'name' => 'Carlos Rodríguez',
                'email' => 'carlos.customer@test.com',
                'role' => 'customer',
                'phone' => '+57 300 333 3333',
            ],
        ];

        foreach ($testUsers as $userData) {
            \App\Models\User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => \Hash::make('password123'),
                    'phone' => $userData['phone'],
                    'role' => $userData['role'],
                    'is_active' => true,
                    'role_approved' => true,
                    'role_approved_at' => now(),
                ]
            );
        }

        // Create users with pending role requests
        $pendingUsers = [
            [
                'name' => 'Pedro Martínez',
                'email' => 'pedro.pending@test.com',
                'role' => 'user',
                'role_request' => 'employee',
                'phone' => '+57 300 555 5555',
            ],
            [
                'name' => 'Lucía Ramírez',
                'email' => 'lucia.pending@test.com',
                'role' => 'user',
                'role_request' => 'accountant',
                'phone' => '+57 300 666 6666',
            ],
        ];

        foreach ($pendingUsers as $userData) {
            \App\Models\User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => \Hash::make('password123'),
                    'phone' => $userData['phone'],
                    'role' => $userData['role'],
                    'role_request' => $userData['role_request'],
                    'role_approved' => false,
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Admin test data created successfully!');
        $this->command->info('Admin credentials: admin@admin.com / admin123');
    }
}

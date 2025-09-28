<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user with real credentials for testing
        User::create([
            'name' => 'Administrador IGM',
            'email' => 'admin@igmcolombia.com',
            'email_verified_at' => now(),
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create secondary admin
        User::create([
            'name' => 'Ricardo García',
            'email' => 'ricardo.garcia@igmcolombia.com',
            'email_verified_at' => now(),
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create regular users
        User::create([
            'name' => 'María González',
            'email' => 'maria.gonzalez@igmcolombia.com',
            'email_verified_at' => now(),
            'password' => Hash::make('User123!'),
            'role' => 'user',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Carlos Rodríguez',
            'email' => 'carlos.rodriguez@igmcolombia.com',
            'email_verified_at' => now(),
            'password' => Hash::make('User123!'),
            'role' => 'user',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Ana López',
            'email' => 'ana.lopez@igmcolombia.com',
            'email_verified_at' => now(),
            'password' => Hash::make('User123!'),
            'role' => 'user',
            'is_active' => true,
        ]);

        // Create some inactive users for testing
        User::create([
            'name' => 'Usuario Inactivo',
            'email' => 'inactive@igmcolombia.com',
            'email_verified_at' => now(),
            'password' => Hash::make('User123!'),
            'role' => 'user',
            'is_active' => false,
        ]);

        // Create additional users using factory for volume
        User::factory(10)->create();
    }
}

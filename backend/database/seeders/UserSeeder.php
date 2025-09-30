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
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@igmcolombia.com'],
            [
                'name' => 'Administrador IGM',
                'email_verified_at' => now(),
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Secondary admin
        User::updateOrCreate(
            ['email' => 'ricardo.garcia@igmcolombia.com'],
            [
                'name' => 'Ricardo García',
                'email_verified_at' => now(),
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Regular users
        User::updateOrCreate(
            ['email' => 'maria.gonzalez@igmcolombia.com'],
            [
                'name' => 'María González',
                'email_verified_at' => now(),
                'password' => Hash::make('User123!'),
                'role' => 'user',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'carlos.rodriguez@igmcolombia.com'],
            [
                'name' => 'Carlos Rodríguez',
                'email_verified_at' => now(),
                'password' => Hash::make('User123!'),
                'role' => 'user',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'ana.lopez@igmcolombia.com'],
            [
                'name' => 'Ana López',
                'email_verified_at' => now(),
                'password' => Hash::make('User123!'),
                'role' => 'user',
                'is_active' => true,
            ]
        );

        // Accountant user
        User::updateOrCreate(
            ['email' => 'contador@igmcolombia.com'],
            [
                'name' => 'Contador Principal',
                'email_verified_at' => now(),
                'password' => Hash::make('Contador123!'),
                'role' => 'accountant',
                'is_active' => true,
            ]
        );

        // Employee user
        User::updateOrCreate(
            ['email' => 'empleado@igmcolombia.com'],
            [
                'name' => 'Empleado Ejemplo',
                'email_verified_at' => now(),
                'password' => Hash::make('Empleado123!'),
                'role' => 'employee',
                'is_active' => true,
            ]
        );

        // Client users
        User::updateOrCreate(
            ['email' => 'cliente1@igmcolombia.com'],
            [
                'name' => 'Cliente Uno',
                'email_verified_at' => now(),
                'password' => Hash::make('Cliente123!'),
                'role' => 'customer',
                'is_active' => true,
            ]
        );
        User::updateOrCreate(
            ['email' => 'cliente2@igmcolombia.com'],
            [
                'name' => 'Cliente Dos',
                'email_verified_at' => now(),
                'password' => Hash::make('Cliente123!'),
                'role' => 'customer',
                'is_active' => true,
            ]
        );

        // Inactive user
        User::updateOrCreate(
            ['email' => 'inactive@igmcolombia.com'],
            [
                'name' => 'Usuario Inactivo',
                'email_verified_at' => now(),
                'password' => Hash::make('User123!'),
                'role' => 'user',
                'is_active' => false,
            ]
        );

        // Additional users using factory for volume
        User::factory(10)->create();
    }
}

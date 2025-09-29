<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🔑 ADMINISTRADOR DEL SISTEMA
        User::create([
            'name' => 'Administrador Principal',
            'email' => 'admin@facturacion.com',
            'password' => Hash::make('admin123'),
            'phone' => '+57 310 123 4567',
            'role' => 'admin',
            'role_approved' => true,
            'role_approved_at' => now(),
            'is_active' => true,
        ]);

        // 👨‍💼 EMPLEADO DE FACTURACIÓN (Crea facturas)
        User::create([
            'name' => 'María González - Empleada',
            'email' => 'maria@facturacion.com',
            'password' => Hash::make('employee123'),
            'phone' => '+57 320 234 5678',
            'role' => 'employee',
            'role_approved' => true,
            'role_approved_at' => now(),
            'is_active' => true,
        ]);

        // 🧮 CONTADOR (Ve reportes y estadísticas)
        User::create([
            'name' => 'Carlos Rodríguez - Contador',
            'email' => 'contador@facturacion.com',
            'password' => Hash::make('accountant123'),
            'phone' => '+57 330 345 6789',
            'role' => 'accountant',
            'role_approved' => true,
            'role_approved_at' => now(),
            'is_active' => true,
        ]);

        // 🏢 CLIENTE (Recibe facturas de la empresa)
        User::create([
            'name' => 'Empresa ABC S.A.S.',
            'email' => 'facturacion@empresaabc.com',
            'password' => Hash::make('customer123'),
            'phone' => '+57 340 456 7890',
            'role' => 'customer',
            'role_approved' => true,
            'role_approved_at' => now(),
            'is_active' => true,
        ]);

        // 👤 USUARIO BÁSICO (Acceso limitado al sistema)
        User::create([
            'name' => 'Usuario Básico',
            'email' => 'usuario@ejemplo.com',
            'password' => Hash::make('user123'),
            'phone' => '+57 350 567 8901',
            'role' => 'user',
            'role_approved' => true,
            'role_approved_at' => now(),
            'is_active' => true,
        ]);

        // ⏳ USUARIO CON SOLICITUD DE ROL ADMIN PENDIENTE
        User::create([
            'name' => 'Laura Martínez - Solicita Admin',
            'email' => 'laura@ejemplo.com',
            'password' => Hash::make('pending123'),
            'phone' => '+57 360 678 9012',
            'role' => 'user',
            'role_request' => 'admin',
            'role_approved' => false,
            'is_active' => true,
        ]);

        // ⏳ USUARIO CON SOLICITUD DE ROL EMPLEADO PENDIENTE
        User::create([
            'name' => 'Pedro Sánchez - Solicita Empleado',
            'email' => 'pedro@ejemplo.com',
            'password' => Hash::make('pending123'),
            'phone' => '+57 370 789 0123',
            'role' => 'user',
            'role_request' => 'employee',
            'role_approved' => false,
            'is_active' => true,
        ]);
    }
}

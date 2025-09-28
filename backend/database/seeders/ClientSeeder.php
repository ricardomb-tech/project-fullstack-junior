<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = [
            [
                'name' => 'Empresas Públicas de Medellín',
                'email' => 'contacto@epm.com.co',
                'phone' => '+57 4 380 7000',
                'address' => 'Carrera 58 No. 42-125, Medellín, Antioquia',
                'document_type' => 'NIT',
                'document_number' => '890900274-3',
                'is_active' => true,
            ],
            [
                'name' => 'Grupo Bancolombia S.A.',
                'email' => 'servicioalcliente@bancolombia.com.co',
                'phone' => '+57 4 404 3000',
                'address' => 'Calle 50 No. 51-66, Medellín, Antioquia',
                'document_type' => 'NIT',
                'document_number' => '890903938-8',
                'is_active' => true,
            ],
            [
                'name' => 'María Isabel Vélez Gómez',
                'email' => 'maria.velez@gmail.com',
                'phone' => '+57 300 123 4567',
                'address' => 'Calle 10 No. 20-30, Apartamento 501, Bogotá',
                'document_type' => 'CC',
                'document_number' => '52123456',
                'is_active' => true,
            ],
            [
                'name' => 'TechCorp Solutions S.A.S.',
                'email' => 'info@techcorp.co',
                'phone' => '+57 1 234 5678',
                'address' => 'Zona Rosa, Calle 72 No. 10-34, Oficina 801, Bogotá',
                'document_type' => 'NIT',
                'document_number' => '901234567-1',
                'is_active' => true,
            ],
            [
                'name' => 'Cliente Inactivo Ltda.',
                'email' => 'inactive@company.com',
                'phone' => '+57 5 555 5555',
                'address' => 'Dirección no válida',
                'document_type' => 'NIT',
                'document_number' => '999999999-9',
                'is_active' => false,
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}

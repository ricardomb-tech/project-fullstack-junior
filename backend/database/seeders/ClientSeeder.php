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
                'name' => 'Empresas Públicas de Medellín E.S.P.',
                'email' => 'contacto@epm.com.co',
                'phone' => '+57 4 380 7000',
                'address' => 'Carrera 58 No. 42-125, Centro Administrativo La Alpujarra, Medellín, Antioquia',
                'document_type' => 'NIT',
                'document_number' => '890900274-3',
                'is_active' => true,
            ],
            [
                'name' => 'Grupo Bancolombia S.A.',
                'email' => 'servicioalcliente@bancolombia.com.co',
                'phone' => '+57 4 404 3000',
                'address' => 'Calle 50 No. 51-66, Torre Bancolombia, Medellín, Antioquia',
                'document_type' => 'NIT',
                'document_number' => '890903938-8',
                'is_active' => true,
            ],
            [
                'name' => 'María Isabel Vélez Gómez',
                'email' => 'maria.velez@gmail.com',
                'phone' => '+57 300 123 4567',
                'address' => 'Calle 10 No. 20-30, Apartamento 501, Chapinero, Bogotá D.C.',
                'document_type' => 'CC',
                'document_number' => '52123456',
                'is_active' => true,
            ],
            [
                'name' => 'TechCorp Solutions S.A.S.',
                'email' => 'info@techcorp.co',
                'phone' => '+57 1 234 5678',
                'address' => 'Zona Rosa, Calle 72 No. 10-34, Oficina 801, Bogotá D.C.',
                'document_type' => 'NIT',
                'document_number' => '901234567-1',
                'is_active' => true,
            ],
            [
                'name' => 'Almacenes Éxito S.A.',
                'email' => 'clientes@exito.com',
                'phone' => '+57 4 339 6565',
                'address' => 'Carrera 48 No. 32B Sur-139, Envigado, Antioquia',
                'document_type' => 'NIT',
                'document_number' => '890900608-9',
                'is_active' => true,
            ],
            [
                'name' => 'Carlos Alberto Rodríguez Moreno',
                'email' => 'carlos.rodriguez@hotmail.com',
                'phone' => '+57 311 456 7890',
                'address' => 'Carrera 15 No. 88-45, Apartamento 302, Bogotá D.C.',
                'document_type' => 'CC',
                'document_number' => '79876543',
                'is_active' => true,
            ],
            [
                'name' => 'Constructora Bolívar S.A.',
                'email' => 'atencioncliente@constructorabolivar.com',
                'phone' => '+57 1 423 0808',
                'address' => 'Calle 72 No. 10-07, Piso 8, Bogotá D.C.',
                'document_type' => 'NIT',
                'document_number' => '860007538-6',
                'is_active' => true,
            ],
            [
                'name' => 'Ana María Gómez Torres',
                'email' => 'ana.gomez@gmail.com',
                'phone' => '+57 320 789 0123',
                'address' => 'Calle 85 No. 15-22, Apartamento 1204, Bogotá D.C.',
                'document_type' => 'CC',
                'document_number' => '53987654',
                'is_active' => true,
            ],
            [
                'name' => 'Farmacéuticas Tecnoquímicas S.A.',
                'email' => 'info@tecnoquimicas.com.co',
                'phone' => '+57 6 347 8300',
                'address' => 'Calle 23 No. 7-39, Cali, Valle del Cauca',
                'document_type' => 'NIT',
                'document_number' => '890302306-1',
                'is_active' => true,
            ],
            [
                'name' => 'Servicios Integrales del Norte Ltda.',
                'email' => 'gerencia@serviciosnorte.com',
                'phone' => '+57 5 368 2500',
                'address' => 'Carrera 54 No. 75-123, Barranquilla, Atlántico',
                'document_type' => 'NIT',
                'document_number' => '890123456-7',
                'is_active' => true,
            ],
            [
                'name' => 'Cliente Temporal S.A.S.',
                'email' => 'temporal@empresa.com',
                'phone' => '+57 4 555 1234',
                'address' => 'Dirección temporal para pruebas',
                'document_type' => 'NIT',
                'document_number' => '900999888-5',
                'is_active' => false,
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}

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
                'name' => 'ABC Corporation',
                'email' => 'contact@abc-corp.com',
                'phone' => '+1234567890',
                'address' => '123 Business St, Business City, BC 12345',
                'document_type' => 'NIT',
                'document_number' => '900123456-1',
                'is_active' => true,
            ],
            [
                'name' => 'Tech Solutions Ltd',
                'email' => 'info@techsolutions.com',
                'phone' => '+1987654321',
                'address' => '456 Tech Ave, Innovation City, IC 67890',
                'document_type' => 'NIT',
                'document_number' => '900987654-2',
                'is_active' => true,
            ],
            [
                'name' => 'Maria Rodriguez',
                'email' => 'maria.rodriguez@email.com',
                'phone' => '+1122334455',
                'address' => '789 Residential St, Home City, HC 11223',
                'document_type' => 'CC',
                'document_number' => '12345678',
                'is_active' => true,
            ],
            [
                'name' => 'Global Services Inc',
                'email' => 'hello@globalservices.com',
                'phone' => '+1555666777',
                'address' => '321 Global Plaza, World City, WC 44556',
                'document_type' => 'NIT',
                'document_number' => '900555666-3',
                'is_active' => true,
            ],
            [
                'name' => 'Inactive Client',
                'email' => 'inactive@example.com',
                'phone' => '+1000000000',
                'address' => 'Inactive Street',
                'document_type' => 'CC',
                'document_number' => '00000000',
                'is_active' => false,
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}

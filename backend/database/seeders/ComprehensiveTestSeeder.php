<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Support\Facades\Hash;

class ComprehensiveTestSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@igmcolombia.com'],
            [
                'name' => 'Administrador IGM',
                'password' => Hash::make('admin123'),
                'phone' => '+57 300 100 0000',
                'role' => 'admin',
                'is_active' => true,
                'role_approved' => true,
                'role_approved_at' => now(),
            ]
        );

        // Create employees
        $employees = [
            [
                'name' => 'Juan Carlos Pérez',
                'email' => 'juan.perez@igmcolombia.com',
                'phone' => '+57 300 111 1111',
                'role' => 'employee',
            ],
            [
                'name' => 'Ana María López',
                'email' => 'ana.lopez@igmcolombia.com',
                'phone' => '+57 300 111 2222',
                'role' => 'employee',
            ],
            [
                'name' => 'Carlos Eduardo Martínez',
                'email' => 'carlos.martinez@igmcolombia.com',
                'phone' => '+57 300 111 3333',
                'role' => 'employee',
            ],
        ];

        foreach ($employees as $employeeData) {
            User::firstOrCreate(
                ['email' => $employeeData['email']],
                array_merge($employeeData, [
                    'password' => Hash::make('employee123'),
                    'is_active' => true,
                    'role_approved' => true,
                    'role_approved_at' => now(),
                ])
            );
        }

        // Create accountants
        $accountants = [
            [
                'name' => 'María Elena Gómez',
                'email' => 'maria.gomez@igmcolombia.com',
                'phone' => '+57 300 222 1111',
                'role' => 'accountant',
            ],
            [
                'name' => 'Luis Fernando Torres',
                'email' => 'luis.torres@igmcolombia.com',
                'phone' => '+57 300 222 2222',
                'role' => 'accountant',
            ],
        ];

        foreach ($accountants as $accountantData) {
            User::firstOrCreate(
                ['email' => $accountantData['email']],
                array_merge($accountantData, [
                    'password' => Hash::make('accountant123'),
                    'is_active' => true,
                    'role_approved' => true,
                    'role_approved_at' => now(),
                ])
            );
        }

        // Create customers
        $customers = [
            [
                'name' => 'Empresa ABC Ltda.',
                'email' => 'contacto@abc.com',
                'phone' => '+57 300 333 1111',
                'role' => 'customer',
            ],
            [
                'name' => 'Comercial XYZ S.A.S.',
                'email' => 'admin@xyz.com',
                'phone' => '+57 300 333 2222',
                'role' => 'customer',
            ],
            [
                'name' => 'Servicios DEF E.U.',
                'email' => 'info@def.com',
                'phone' => '+57 300 333 3333',
                'role' => 'customer',
            ],
            [
                'name' => 'Industrias GHI S.A.',
                'email' => 'ventas@ghi.com',
                'phone' => '+57 300 333 4444',
                'role' => 'customer',
            ],
            [
                'name' => 'Soluciones JKL Ltda.',
                'email' => 'gerencia@jkl.com',
                'phone' => '+57 300 333 5555',
                'role' => 'customer',
            ],
        ];

        foreach ($customers as $customerData) {
            User::firstOrCreate(
                ['email' => $customerData['email']],
                array_merge($customerData, [
                    'password' => Hash::make('customer123'),
                    'is_active' => true,
                    'role_approved' => true,
                    'role_approved_at' => now(),
                ])
            );
        }

        // Create users with pending role requests
        $pendingUsers = [
            [
                'name' => 'Pedro Alejandro Silva',
                'email' => 'pedro.silva@test.com',
                'phone' => '+57 300 444 1111',
                'role' => 'user',
                'role_request' => 'employee',
            ],
            [
                'name' => 'Laura Beatriz Ramírez',
                'email' => 'laura.ramirez@test.com',
                'phone' => '+57 300 444 2222',
                'role' => 'user',
                'role_request' => 'accountant',
            ],
            [
                'name' => 'Roberto Andrés Herrera',
                'email' => 'roberto.herrera@test.com',
                'phone' => '+57 300 444 3333',
                'role' => 'user',
                'role_request' => 'admin',
            ],
            [
                'name' => 'Diana Carolina Morales',
                'email' => 'diana.morales@test.com',
                'phone' => '+57 300 444 4444',
                'role' => 'customer',
                'role_request' => 'employee',
            ],
        ];

        foreach ($pendingUsers as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                array_merge($userData, [
                    'password' => Hash::make('user123'),
                    'is_active' => true,
                    'role_approved' => false,
                ])
            );
        }

        // Create clients (for invoicing)
        $clients = [
            [
                'name' => 'Constructora Andina S.A.S.',
                'email' => 'contacto@constructoraandina.com',
                'phone' => '+57 1 234 5678',
                'address' => 'Calle 50 #15-30, Bogotá',
                'document_type' => 'NIT',
                'document_number' => '900123456-1',
                'is_active' => true,
            ],
            [
                'name' => 'Distribuidora del Norte Ltda.',
                'email' => 'ventas@distrinorte.com',
                'phone' => '+57 5 345 6789',
                'address' => 'Carrera 45 #20-15, Barranquilla',
                'document_type' => 'NIT',
                'document_number' => '800234567-2',
                'is_active' => true,
            ],
            [
                'name' => 'Tecnología y Sistemas S.A.',
                'email' => 'info@tecnosistemas.com',
                'phone' => '+57 4 456 7890',
                'address' => 'Avenida 80 #35-25, Medellín',
                'document_type' => 'NIT',
                'document_number' => '700345678-3',
                'is_active' => true,
            ],
            [
                'name' => 'Servicios Integrales del Valle',
                'email' => 'admin@servivalle.com',
                'phone' => '+57 2 567 8901',
                'address' => 'Calle 25 #10-40, Cali',
                'document_type' => 'NIT',
                'document_number' => '600456789-4',
                'is_active' => true,
            ],
            [
                'name' => 'Consultoría Empresarial Plus',
                'email' => 'contacto@consultoriaplus.com',
                'phone' => '+57 7 678 9012',
                'address' => 'Carrera 12 #45-60, Bucaramanga',
                'document_type' => 'NIT',
                'document_number' => '500567890-5',
                'is_active' => true,
            ],
        ];

        foreach ($clients as $clientData) {
            Client::firstOrCreate(
                ['email' => $clientData['email']],
                $clientData
            );
        }

        // Create invoices
        $clients = Client::all();
        $employees = User::where('role', 'employee')->get();

        if ($clients->count() > 0 && $employees->count() > 0) {
            $invoiceStatuses = ['draft', 'sent', 'paid', 'overdue', 'cancelled'];

            // Get the last invoice number to continue numbering
            $lastInvoice = Invoice::orderBy('invoice_number', 'desc')->first();
            $startNumber = 1;
            if ($lastInvoice && preg_match('/INV-(\d+)/', $lastInvoice->invoice_number, $matches)) {
                $startNumber = intval($matches[1]) + 1;
            }

            for ($i = 0; $i < 25; $i++) {
                $client = $clients->random();
                $employee = $employees->random();
                $status = $invoiceStatuses[array_rand($invoiceStatuses)];

                // Generate random date within last 6 months
                $createdAt = now()->subDays(rand(1, 180));
                $dueDate = $createdAt->copy()->addDays(30);

                $invoice = Invoice::create([
                    'client_id' => $client->id,
                    'user_id' => $employee->id,
                    'invoice_number' => 'INV-' . str_pad($startNumber + $i, 4, '0', STR_PAD_LEFT),
                    'issue_date' => $createdAt->toDateString(),
                    'due_date' => $dueDate->toDateString(),
                    'status' => $status,
                    'subtotal' => 0, // Will be calculated after adding items
                    'tax_amount' => 0,
                    'total_amount' => 0,
                    'notes' => 'Factura generada automáticamente para pruebas del sistema.',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                // Add invoice items
                $itemCount = rand(1, 5);
                $subtotal = 0;

                for ($j = 1; $j <= $itemCount; $j++) {
                    $unitPrice = rand(50000, 2000000); // Between 50k and 2M COP
                    $quantity = rand(1, 10);
                    $total = $unitPrice * $quantity;
                    $subtotal += $total;

                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'name' => "Producto #$j",
                        'description' => "Servicio/Producto #$j - " . $this->getRandomService(),
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'subtotal' => $total,
                        'tax_rate' => 19.00,
                        'tax_amount' => $total * 0.19,
                        'total' => $total * 1.19,
                    ]);
                }

                // Update invoice totals
                $taxAmount = $subtotal * 0.19; // 19% IVA
                $total = $subtotal + $taxAmount;

                $invoice->update([
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'total_amount' => $total,
                ]);
            }
        }

        $this->command->info('Comprehensive test data created successfully!');
        $this->command->info('Users created:');
        $this->command->info('- Admin: admin@igmcolombia.com / admin123');
        $this->command->info('- Employees: employee123');
        $this->command->info('- Accountants: accountant123');
        $this->command->info('- Customers: customer123');
        $this->command->info('- Pending users: user123');
    }

    private function getRandomService(): string
    {
        $services = [
            'Consultoría en TI',
            'Desarrollo de Software',
            'Mantenimiento de Equipos',
            'Soporte Técnico',
            'Capacitación Empresarial',
            'Auditoría de Sistemas',
            'Servicios de Cloud',
            'Licencias de Software',
            'Equipos de Cómputo',
            'Servicios de Red',
        ];

        return $services[array_rand($services)];
    }
}

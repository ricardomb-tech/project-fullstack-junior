<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = Client::all();
        $users = User::all();

        if ($clients->isEmpty() || $users->isEmpty()) {
            $this->command->info('Please run ClientSeeder and UserSeeder first.');
            return;
        }

        // Create recent invoices with items
        for ($i = 1; $i <= 15; $i++) {
            $client = $clients->random();
            $user = $users->random();
            $issueDate = Carbon::now()->subDays(rand(0, 30));
            $dueDate = $issueDate->copy()->addDays(30);

            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'client_id' => $client->id,
                'user_id' => $user->id,
                'issue_date' => $issueDate,
                'due_date' => $dueDate,
                'description' => $this->getRandomDescription(),
                'status' => $this->getRandomStatus($dueDate),
                'notes' => rand(0, 1) ? $this->getRandomNotes() : null,
                'subtotal' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
            ]);

            // Add items to invoice
            $itemCount = rand(1, 4);
            for ($j = 1; $j <= $itemCount; $j++) {
                $quantity = rand(1, 10);
                $unitPrice = rand(50000, 500000); // Colombian pesos
                $taxRate = 19.00; // IVA Colombia

                $subtotal = $quantity * $unitPrice;
                $taxAmount = ($subtotal * $taxRate) / 100;
                $total = $subtotal + $taxAmount;

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'name' => $this->getRandomItemName(),
                    'description' => $this->getRandomItemDescription(),
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'tax_rate' => $taxRate,
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'total' => $total,
                ]);
            }

            // Update invoice totals
            $totals = $invoice->calculateTotals();
            $invoice->update($totals);
        }

        // Create older invoices
        for ($i = 16; $i <= 30; $i++) {
            $client = $clients->random();
            $user = $users->random();
            $issueDate = Carbon::now()->subDays(rand(31, 180));
            $dueDate = $issueDate->copy()->addDays(30);

            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'client_id' => $client->id,
                'user_id' => $user->id,
                'issue_date' => $issueDate,
                'due_date' => $dueDate,
                'description' => $this->getRandomDescription(),
                'status' => $this->getOlderInvoiceStatus(),
                'notes' => rand(0, 1) ? $this->getRandomNotes() : null,
                'subtotal' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
            ]);

            // Add items
            $itemCount = rand(1, 3);
            for ($j = 1; $j <= $itemCount; $j++) {
                $quantity = rand(1, 5);
                $unitPrice = rand(25000, 300000);
                $taxRate = 19.00;

                $subtotal = $quantity * $unitPrice;
                $taxAmount = ($subtotal * $taxRate) / 100;
                $total = $subtotal + $taxAmount;

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'name' => $this->getRandomItemName(),
                    'description' => $this->getRandomItemDescription(),
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'tax_rate' => $taxRate,
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'total' => $total,
                ]);
            }

            $totals = $invoice->calculateTotals();
            $invoice->update($totals);
        }
    }

    private function getRandomStatus($dueDate): string
    {
        $statuses = ['draft', 'sent', 'paid'];

        if ($dueDate->isPast()) {
            $statuses[] = 'overdue';
            $statuses[] = 'overdue'; // Higher chance of overdue for past due dates
        }

        return $statuses[array_rand($statuses)];
    }

    private function getOlderInvoiceStatus(): string
    {
        // Older invoices are more likely to be paid or overdue
        $statuses = ['paid', 'paid', 'paid', 'overdue', 'cancelled'];
        return $statuses[array_rand($statuses)];
    }

    private function getRandomDescription(): string
    {
        $descriptions = [
            'Servicios de consultoría en tecnología',
            'Desarrollo de aplicación web personalizada',
            'Mantenimiento y soporte técnico mensual',
            'Licencias de software empresarial',
            'Servicios de diseño gráfico y branding',
            'Capacitación en herramientas digitales',
            'Auditoría de sistemas informáticos',
            'Implementación de infraestructura cloud',
            'Servicios de marketing digital',
            'Desarrollo de estrategia de negocio',
        ];

        return $descriptions[array_rand($descriptions)];
    }

    private function getRandomNotes(): string
    {
        $notes = [
            'Pagadero a 30 días desde la fecha de emisión.',
            'Incluye IVA del 19% según normativa colombiana.',
            'Favor realizar transferencia a cuenta bancaria registrada.',
            'Servicio prestado durante el mes en curso.',
            'Descuento aplicado por pronto pago.',
            'Requiere aprobación de presupuesto adicional.',
        ];

        return $notes[array_rand($notes)];
    }

    private function getRandomItemName(): string
    {
        $items = [
            'Horas de consultoría senior',
            'Licencia de software anual',
            'Desarrollo de módulo personalizado',
            'Soporte técnico especializado',
            'Diseño de interfaz de usuario',
            'Configuración de servidor',
            'Capacitación presencial',
            'Auditoría de seguridad',
            'Mantenimiento preventivo',
            'Integración de sistemas',
        ];

        return $items[array_rand($items)];
    }

    private function getRandomItemDescription(): ?string
    {
        $descriptions = [
            'Incluye documentación técnica y garantía',
            'Servicios prestados por profesional certificado',
            'Con soporte técnico incluido por 6 meses',
            'Implementación según mejores prácticas',
            'Cumple con estándares de calidad ISO',
            'Incluye capacitación básica del usuario final',
        ];

        return rand(0, 1) ? $descriptions[array_rand($descriptions)] : null;
    }
}

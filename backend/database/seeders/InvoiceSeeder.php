<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = Client::where('is_active', true)->get();
        $users = User::all();

        if ($clients->isEmpty() || $users->isEmpty()) {
            return; // Skip if no clients or users exist
        }

        $invoices = [
            [
                'invoice_number' => 'INV-000001',
                'client_id' => $clients->first()->id,
                'user_id' => $users->first()->id,
                'issue_date' => now()->subDays(30),
                'due_date' => now()->subDays(15),
                'description' => 'Website development services',
                'subtotal' => 5000.00,
                'tax_amount' => 950.00,
                'total_amount' => 5950.00,
                'status' => 'paid',
                'notes' => 'Payment received on time',
            ],
            [
                'invoice_number' => 'INV-000002',
                'client_id' => $clients->count() > 1 ? $clients->get(1)->id : $clients->first()->id,
                'user_id' => $users->first()->id,
                'issue_date' => now()->subDays(15),
                'due_date' => now()->addDays(15),
                'description' => 'Mobile app development',
                'subtotal' => 8000.00,
                'tax_amount' => 1520.00,
                'total_amount' => 9520.00,
                'status' => 'sent',
                'notes' => 'Awaiting payment',
            ],
            [
                'invoice_number' => 'INV-000003',
                'client_id' => $clients->count() > 2 ? $clients->get(2)->id : $clients->first()->id,
                'user_id' => $users->count() > 1 ? $users->get(1)->id : $users->first()->id,
                'issue_date' => now()->subDays(45),
                'due_date' => now()->subDays(30),
                'description' => 'Consulting services',
                'subtotal' => 3000.00,
                'tax_amount' => 570.00,
                'total_amount' => 3570.00,
                'status' => 'overdue',
                'notes' => 'Payment overdue - need to follow up',
            ],
            [
                'invoice_number' => 'INV-000004',
                'client_id' => $clients->first()->id,
                'user_id' => $users->first()->id,
                'issue_date' => now()->subDays(5),
                'due_date' => now()->addDays(25),
                'description' => 'SEO optimization services',
                'subtotal' => 2500.00,
                'tax_amount' => 475.00,
                'total_amount' => 2975.00,
                'status' => 'draft',
                'notes' => 'Draft invoice - review before sending',
            ],
            [
                'invoice_number' => 'INV-000005',
                'client_id' => $clients->count() > 3 ? $clients->get(3)->id : $clients->first()->id,
                'user_id' => $users->first()->id,
                'issue_date' => now()->subDays(60),
                'due_date' => now()->subDays(45),
                'description' => 'Cancelled project',
                'subtotal' => 1500.00,
                'tax_amount' => 285.00,
                'total_amount' => 1785.00,
                'status' => 'cancelled',
                'notes' => 'Project cancelled by client',
            ],
        ];

        foreach ($invoices as $invoice) {
            Invoice::create($invoice);
        }
    }
}

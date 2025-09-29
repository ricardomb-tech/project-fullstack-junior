<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;

class UpdateOverdueInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:update-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update overdue invoices status based on due date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for overdue invoices...');

        $overdueInvoices = Invoice::where('due_date', '<', now())
            ->whereNotIn('status', [Invoice::STATUS_PAID, Invoice::STATUS_CANCELLED])
            ->where('status', '!=', Invoice::STATUS_OVERDUE)
            ->get();

        if ($overdueInvoices->isEmpty()) {
            $this->info('No overdue invoices found.');
            return 0;
        }

        $count = 0;
        foreach ($overdueInvoices as $invoice) {
            $invoice->update(['status' => Invoice::STATUS_OVERDUE]);
            $count++;

            $this->line("Invoice #{$invoice->invoice_number} marked as overdue");
        }

        $this->info("Updated {$count} overdue invoices.");
        return 0;
    }
}

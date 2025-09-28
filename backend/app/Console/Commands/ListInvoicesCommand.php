<?php

namespace App\Console\Commands;

use App\Services\InvoiceService;
use Illuminate\Console\Command;

class ListInvoicesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:list
                            {--status= : Filter by invoice status (draft, sent, paid, overdue, cancelled)}
                            {--client= : Filter by client ID}
                            {--limit=10 : Number of invoices to display}
                            {--overdue : Show only overdue invoices}
                            {--stats : Show invoice statistics}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List invoices with filtering options and statistics';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $invoiceService = app(InvoiceService::class);

        // Show statistics if requested
        if ($this->option('stats')) {
            $this->displayStatistics($invoiceService);
            return;
        }

        // Build filters
        $filters = [];

        if ($this->option('status')) {
            $filters['status'] = $this->option('status');
        }

        if ($this->option('client')) {
            $filters['client_id'] = $this->option('client');
        }

        if ($this->option('overdue')) {
            $filters['status'] = 'overdue';
        }

        $limit = (int) $this->option('limit');

        // Get invoices
        $invoices = $invoiceService->getAll($filters, 'created_at', 'desc', $limit);

        if ($invoices->isEmpty()) {
            $this->info('No invoices found with the specified criteria.');
            return;
        }

        // Display invoices in a table
        $headers = ['ID', 'Number', 'Client', 'Amount', 'Status', 'Issue Date', 'Due Date'];
        $rows = [];

        foreach ($invoices as $invoice) {
            $rows[] = [
                $invoice->id,
                $invoice->invoice_number,
                $invoice->client->name ?? 'N/A',
                '$' . number_format($invoice->total_amount, 2),
                strtoupper($invoice->status),
                $invoice->issue_date->format('Y-m-d'),
                $invoice->due_date->format('Y-m-d'),
            ];
        }

        $this->table($headers, $rows);

        $this->info("Showing {$invoices->count()} invoices");

        // Show pagination info if applicable
        if ($invoices instanceof \Illuminate\Pagination\LengthAwarePaginator) {
            $this->line("Total: {$invoices->total()} invoices");
        }
    }

    /**
     * Display invoice statistics.
     */
    private function displayStatistics(InvoiceService $invoiceService): void
    {
        $stats = $invoiceService->getStatistics();

        $this->info('=== INVOICE STATISTICS ===');
        $this->newLine();

        $this->line("📊 <info>Total Invoices:</info> {$stats['total_invoices']}");
        $this->line("💰 <info>Total Amount:</info> $" . number_format($stats['total_amount'], 2));
        $this->newLine();

        $this->line("✅ <info>Paid Invoices:</info> {$stats['paid_invoices']}");
        $this->line("💵 <info>Paid Amount:</info> $" . number_format($stats['paid_amount'], 2));
        $this->newLine();

        $this->line("📤 <info>Pending Invoices:</info> {$stats['pending_invoices']}");
        $this->line("💸 <info>Pending Amount:</info> $" . number_format($stats['pending_amount'], 2));
        $this->newLine();

        $this->line("⚠️  <info>Overdue Invoices:</info> {$stats['overdue_invoices']}");
        $this->line("🔴 <info>Overdue Amount:</info> $" . number_format($stats['overdue_amount'], 2));
        $this->newLine();

        $this->line("📝 <info>Draft Invoices:</info> {$stats['draft_invoices']}");

        // Recent invoices
        $this->newLine();
        $this->info('=== RECENT INVOICES ===');
        $recent = $invoiceService->getRecentInvoices(5);

        $headers = ['Number', 'Client', 'Amount', 'Status', 'Date'];
        $rows = [];

        foreach ($recent as $invoice) {
            $rows[] = [
                $invoice->invoice_number,
                $invoice->client->name ?? 'N/A',
                '$' . number_format($invoice->total_amount, 2),
                strtoupper($invoice->status),
                $invoice->created_at->format('Y-m-d'),
            ];
        }

        $this->table($headers, $rows);
    }
}

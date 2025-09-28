<?php

namespace App\Console\Commands;

use App\Services\InvoiceService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CacheInvoiceDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:cache
                            {--clear : Clear invoice cache}
                            {--refresh : Refresh all cached data}
                            {--stats : Cache statistics only}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage invoice data caching for improved performance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $invoiceService = app(InvoiceService::class);

        if ($this->option('clear')) {
            $this->clearCache();
            return;
        }

        if ($this->option('refresh')) {
            $this->refreshCache($invoiceService);
            return;
        }

        if ($this->option('stats')) {
            $this->cacheStats($invoiceService);
            return;
        }

        // Default: warm up cache
        $this->warmUpCache($invoiceService);
    }

    /**
     * Clear all invoice-related cache.
     */
    private function clearCache(): void
    {
        $this->info('🗑️  Clearing invoice cache...');

        $cacheKeys = [
            'invoice_statistics',
            'recent_invoices',
            'overdue_invoices_count',
            'monthly_revenue',
            'top_clients',
        ];

        foreach ($cacheKeys as $key) {
            Cache::forget($key);
        }

        $this->info('✅ Invoice cache cleared successfully!');
    }

    /**
     * Refresh all cached data.
     */
    private function refreshCache(InvoiceService $invoiceService): void
    {
        $this->info('🔄 Refreshing invoice cache...');

        // Clear existing cache first
        $this->clearCache();

        // Warm up cache with fresh data
        $this->warmUpCache($invoiceService);

        $this->info('✅ Invoice cache refreshed successfully!');
    }

    /**
     * Warm up cache with frequently accessed data.
     */
    private function warmUpCache(InvoiceService $invoiceService): void
    {
        $this->info('🔥 Warming up invoice cache...');

        $bar = $this->output->createProgressBar(5);
        $bar->start();

        // Cache invoice statistics
        $stats = $invoiceService->getStatistics();
        Cache::put('invoice_statistics', $stats, now()->addMinutes(30));
        $bar->advance();

        // Cache recent invoices
        $recent = $invoiceService->getRecentInvoices(20);
        Cache::put('recent_invoices', $recent, now()->addMinutes(15));
        $bar->advance();

        // Cache overdue invoices count
        $overdueCount = $invoiceService->getAll(['status' => 'overdue'])->count();
        Cache::put('overdue_invoices_count', $overdueCount, now()->addMinutes(10));
        $bar->advance();

        // Cache monthly revenue (last 12 months)
        $monthlyRevenue = $this->calculateMonthlyRevenue($invoiceService);
        Cache::put('monthly_revenue', $monthlyRevenue, now()->addHours(6));
        $bar->advance();

        // Cache top clients by revenue
        $topClients = $this->getTopClientsByRevenue($invoiceService);
        Cache::put('top_clients', $topClients, now()->addHours(2));
        $bar->advance();

        $bar->finish();
        $this->newLine(2);
        $this->info('✅ Invoice cache warmed up successfully!');

        // Show cache status
        $this->showCacheStatus();
    }

    /**
     * Show cache statistics.
     */
    private function cacheStats(InvoiceService $invoiceService): void
    {
        $this->info('📊 Caching invoice statistics...');

        $stats = $invoiceService->getStatistics();
        Cache::put('invoice_statistics', $stats, now()->addMinutes(30));

        $this->info('✅ Invoice statistics cached for 30 minutes');
    }

    /**
     * Calculate monthly revenue for caching.
     */
    private function calculateMonthlyRevenue(InvoiceService $invoiceService): array
    {
        $monthlyData = [];

        for ($i = 11; $i >= 0; $i--) {
            $startDate = now()->subMonths($i)->startOfMonth();
            $endDate = now()->subMonths($i)->endOfMonth();

            $invoices = $invoiceService->getAll([
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'status' => 'paid'
            ], 'created_at', 'asc', 1000);

            $revenue = $invoices->sum('total_amount');

            $monthlyData[] = [
                'month' => $startDate->format('Y-m'),
                'month_name' => $startDate->format('F Y'),
                'revenue' => $revenue,
                'invoice_count' => $invoices->count(),
            ];
        }

        return $monthlyData;
    }

    /**
     * Get top clients by revenue.
     */
    private function getTopClientsByRevenue(InvoiceService $invoiceService): array
    {
        // This is a simplified version - in a real app you'd want a more efficient query
        $paidInvoices = $invoiceService->getAll(['status' => 'paid'], 'created_at', 'desc', 1000);

        $clientRevenue = [];

        foreach ($paidInvoices as $invoice) {
            $clientId = $invoice->client_id;
            $clientName = $invoice->client->name ?? 'Unknown';

            if (!isset($clientRevenue[$clientId])) {
                $clientRevenue[$clientId] = [
                    'client_name' => $clientName,
                    'total_revenue' => 0,
                    'invoice_count' => 0,
                ];
            }

            $clientRevenue[$clientId]['total_revenue'] += $invoice->total_amount;
            $clientRevenue[$clientId]['invoice_count']++;
        }

        // Sort by revenue and get top 10
        uasort($clientRevenue, function ($a, $b) {
            return $b['total_revenue'] <=> $a['total_revenue'];
        });

        return array_slice($clientRevenue, 0, 10, true);
    }

    /**
     * Show current cache status.
     */
    private function showCacheStatus(): void
    {
        $this->newLine();
        $this->info('📋 Current Cache Status:');

        $cacheItems = [
            'invoice_statistics' => 'Invoice Statistics',
            'recent_invoices' => 'Recent Invoices',
            'overdue_invoices_count' => 'Overdue Count',
            'monthly_revenue' => 'Monthly Revenue',
            'top_clients' => 'Top Clients',
        ];

        foreach ($cacheItems as $key => $description) {
            $status = Cache::has($key) ? '✅ Cached' : '❌ Not Cached';
            $this->line("  {$description}: {$status}");
        }
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CacheService;

class ClearDashboardCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:clear-dashboard {--type=all : Type of cache to clear (all, dashboard, invoices, clients)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear application specific cache (dashboard, invoices, clients)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');

        $this->info('Clearing application cache...');

        switch ($type) {
            case 'dashboard':
                CacheService::clearDashboardCache();
                $this->info('Dashboard cache cleared successfully!');
                break;

            case 'invoices':
                CacheService::clearInvoiceCache();
                $this->info('Invoice cache cleared successfully!');
                break;

            case 'clients':
                CacheService::clearClientCache();
                $this->info('Client cache cleared successfully!');
                break;

            case 'all':
            default:
                CacheService::clearDashboardCache();
                CacheService::clearInvoiceCache();
                CacheService::clearClientCache();
                CacheService::clearUserCache();
                $this->info('All application cache cleared successfully!');
                break;
        }

        // Show cache info
        $this->line('');
        $this->info('Cache configuration:');
        $cacheInfo = CacheService::getCacheInfo();
        $this->table(['Setting', 'Value'], [
            ['Cache Store', $cacheInfo['cache_store']],
            ['Cache Prefix', $cacheInfo['cache_prefix'] ?: 'None'],
        ]);

        return 0;
    }
}

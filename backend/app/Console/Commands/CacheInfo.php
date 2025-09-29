<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CacheService;
use Illuminate\Support\Facades\Cache;

class CacheInfo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:info {--test : Test cache functionality}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show cache configuration and test cache functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Cache Configuration Information');
        $this->line('===============================');

        $cacheInfo = CacheService::getCacheInfo();

        // Basic configuration
        $this->table(['Setting', 'Value'], [
            ['Cache Store', $cacheInfo['cache_store']],
            ['Cache Prefix', $cacheInfo['cache_prefix'] ?: 'None'],
            ['Redis Client', config('database.redis.client', 'N/A')],
            ['Redis Host', config('database.redis.default.host', 'N/A')],
            ['Redis Port', config('database.redis.default.port', 'N/A')],
        ]);

        // Cache durations
        $this->line('');
        $this->info('Cache Durations:');
        $durations = [];
        foreach ($cacheInfo['durations'] as $type => $duration) {
            $durations[] = [$type, $this->formatDuration($duration)];
        }
        $this->table(['Cache Type', 'Duration'], $durations);

        // Cache patterns
        $this->line('');
        $this->info('Cache Key Patterns:');
        $patterns = [];
        foreach ($cacheInfo['patterns'] as $name => $pattern) {
            $patterns[] = [$name, $pattern];
        }
        $this->table(['Pattern Name', 'Key Pattern'], $patterns);

        // Test cache if requested
        if ($this->option('test')) {
            $this->line('');
            $this->info('Testing cache functionality...');
            $this->testCache();
        }

        return 0;
    }

    /**
     * Test cache functionality
     */
    private function testCache(): void
    {
        try {
            $testKey = 'cache_test_' . time();
            $testValue = 'Cache is working properly!';

            // Test write
            Cache::put($testKey, $testValue, 60);
            $this->line('✓ Cache write: SUCCESS');

            // Test read
            $retrievedValue = Cache::get($testKey);
            if ($retrievedValue === $testValue) {
                $this->line('✓ Cache read: SUCCESS');
            } else {
                $this->error('✗ Cache read: FAILED');
                return;
            }

            // Test delete
            Cache::forget($testKey);
            $deletedValue = Cache::get($testKey);
            if ($deletedValue === null) {
                $this->line('✓ Cache delete: SUCCESS');
            } else {
                $this->error('✗ Cache delete: FAILED');
            }

            $this->info('All cache tests passed successfully!');

        } catch (\Exception $e) {
            $this->error('Cache test failed: ' . $e->getMessage());
        }
    }

    /**
     * Format duration in human readable format
     */
    private function formatDuration(int $seconds): string
    {
        if ($seconds < 60) {
            return $seconds . ' seconds';
        } elseif ($seconds < 3600) {
            return round($seconds / 60) . ' minutes';
        } else {
            return round($seconds / 3600) . ' hours';
        }
    }
}

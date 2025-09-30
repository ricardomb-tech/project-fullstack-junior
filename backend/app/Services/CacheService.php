<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class CacheService
{
    /**
     * Cache keys patterns for different entities
     */
    const DASHBOARD_STATS = 'dashboard_stats_';
    const DASHBOARD_SUMMARY = 'dashboard_summary_';
    const RECENT_ACTIVITY = 'recent_activity_';
    const RECENT_INVOICES = 'recent_invoices';
    const INVOICE_STATISTICS = 'invoice_statistics';
    const CLIENT_STATISTICS = 'client_statistics';
    const USER_STATISTICS = 'user_statistics';

    /**
     * Cache durations in seconds
     */
    const CACHE_DURATIONS = [
        'dashboard_stats' => 3600,      // 1 hour
        'dashboard_summary' => 300,     // 5 minutes
        'recent_activity' => 600,       // 10 minutes
        'statistics' => 1800,           // 30 minutes
        'recent_invoices' => 600,       // 10 minutes
    ];

    /**
     * Generate cache key for dashboard stats
     */
    public static function dashboardStatsKey(): string
    {
        return self::DASHBOARD_STATS . now()->format('Y-m-d-H');
    }

    /**
     * Generate cache key for dashboard summary
     */
    public static function dashboardSummaryKey(?int $userId = null): string
    {
        $userId = $userId ?? auth()->id();
        return self::DASHBOARD_SUMMARY . $userId . '_' . now()->format('Y-m-d-H-i');
    }

    /**
     * Generate cache key for recent activity
     */
    public static function recentActivityKey(int $limit = 10): string
    {
        return self::RECENT_ACTIVITY . $limit . '_' . now()->format('Y-m-d-H-i');
    }

    /**
     * Get cache duration for a given type
     */
    public static function getCacheDuration(string $type): int
    {
        return self::CACHE_DURATIONS[$type] ?? 300; // Default 5 minutes
    }

    /**
     * Clear all dashboard related cache
     */
    public static function clearDashboardCache(): void
    {
        $patterns = [
            self::DASHBOARD_STATS,
            self::DASHBOARD_SUMMARY,
            self::RECENT_ACTIVITY,
        ];

        foreach ($patterns as $pattern) {
            self::clearCacheByPattern($pattern);
        }

        // Clear specific keys
        Cache::forget(self::RECENT_INVOICES);
        Cache::forget(self::INVOICE_STATISTICS);
    }

    /**
     * Clear invoice related cache
     */
    public static function clearInvoiceCache(): void
    {
        Cache::forget(self::RECENT_INVOICES);
        Cache::forget(self::INVOICE_STATISTICS);

        // Clear dashboard cache as it depends on invoice data
        self::clearDashboardCache();
    }

    /**
     * Clear client related cache
     */
    public static function clearClientCache(): void
    {
        Cache::forget(self::CLIENT_STATISTICS);

        // Clear dashboard cache as it depends on client data
        self::clearDashboardCache();
    }

    /**
     * Clear user related cache
     */
    public static function clearUserCache(): void
    {
        Cache::forget(self::USER_STATISTICS);
    }

    /**
     * Clear cache by pattern (basic implementation)
     * Note: This is a simplified version. In production with Redis,
     * you might want to use Redis-specific pattern deletion
     */
    private static function clearCacheByPattern(string $pattern): void
    {
    // Para caché en base de datos, se debe consultar y eliminar claves coincidentes (implementación simplificada)
        $today = now()->format('Y-m-d');
        $currentHour = now()->format('H');

        // Limpia horas actuales y previas
        for ($h = max(0, $currentHour - 1); $h <= min(23, $currentHour + 1); $h++) {
            $key = $pattern . $today . '-' . str_pad($h, 2, '0', STR_PAD_LEFT);
            Cache::forget($key);

            // Para claves basadas en minutos
            for ($m = 0; $m < 60; $m += 5) {
                $minuteKey = $key . '-' . str_pad($m, 2, '0', STR_PAD_LEFT);
                Cache::forget($minuteKey);
            }
        }
    }

    /**
     * Warm up cache with fresh data
     */
    public static function warmupDashboardCache(): void
    {
        // This method can be called to pre-populate cache
        // Implementation would depend on your specific needs
    }

    /**
     * Get cache info for debugging
     */
    public static function getCacheInfo(): array
    {
        return [
            'cache_store' => config('cache.default'),
            'cache_prefix' => config('cache.prefix'),
            'durations' => self::CACHE_DURATIONS,
            'patterns' => [
                'dashboard_stats' => self::DASHBOARD_STATS,
                'dashboard_summary' => self::DASHBOARD_SUMMARY,
                'recent_activity' => self::RECENT_ACTIVITY,
                'recent_invoices' => self::RECENT_INVOICES,
                'invoice_statistics' => self::INVOICE_STATISTICS,
            ]
        ];
    }
}

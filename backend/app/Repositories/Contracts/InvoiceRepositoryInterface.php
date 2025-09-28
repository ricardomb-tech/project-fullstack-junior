<?php

namespace App\Repositories\Contracts;

interface InvoiceRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get invoices with filters and sorting.
     */
    public function getFilteredInvoices(array $filters = [], string $sort = 'created_at', string $direction = 'desc', int $perPage = 15);

    /**
     * Get invoice statistics.
     */
    public function getStatistics();

    /**
     * Get overdue invoices.
     */
    public function getOverdueInvoices();

    /**
     * Get recent invoices for caching.
     */
    public function getRecentInvoices(int $limit = 10);

    /**
     * Update invoice status.
     */
    public function updateStatus(int $id, string $status);

    /**
     * Get invoices by client.
     */
    public function getByClient(int $clientId, int $perPage = 15);

    /**
     * Get invoices by date range.
     */
    public function getByDateRange(string $startDate, string $endDate, int $perPage = 15);
}

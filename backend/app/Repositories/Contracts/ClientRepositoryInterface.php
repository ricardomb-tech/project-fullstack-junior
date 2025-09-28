<?php

namespace App\Repositories\Contracts;

interface ClientRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get active clients.
     */
    public function getActiveClients();

    /**
     * Search clients by name or document.
     */
    public function searchClients(string $search, int $perPage = 15);

    /**
     * Toggle client status.
     */
    public function toggleStatus(int $id);

    /**
     * Get client with invoices count.
     */
    public function getWithInvoicesCount(int $perPage = 15);
}

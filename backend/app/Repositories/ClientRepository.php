<?php

namespace App\Repositories;

use App\Models\Client;
use App\Repositories\Contracts\ClientRepositoryInterface;

class ClientRepository extends BaseRepository implements ClientRepositoryInterface
{
    public function __construct(Client $model)
    {
        parent::__construct($model);
    }

    /**
     * Get active clients.
     */
    public function getActiveClients()
    {
        return $this->model->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Search clients by name or document.
     */
    public function searchClients(string $search, int $perPage = 15)
    {
        return $this->model->where(function ($query) use ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('document_number', 'like', '%' . $search . '%');
        })
        ->orderBy('name')
        ->paginate($perPage);
    }

    /**
     * Toggle client status.
     */
    public function toggleStatus(int $id)
    {
        $client = $this->findOrFail($id);
        $client->update(['is_active' => !$client->is_active]);
        return $client->fresh();
    }

    /**
     * Get client with invoices count.
     */
    public function getWithInvoicesCount(int $perPage = 15)
    {
        return $this->model->withCount('invoices')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Get clients with filters.
     */
    public function getFilteredClients(array $filters = [], int $perPage = 15)
    {
        $query = $this->model->withCount('invoices');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('document_number', 'like', '%' . $search . '%');
            });
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (!empty($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }

        return $query->orderBy('name')->paginate($perPage);
    }
}

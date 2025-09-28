<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClientService
{
    /**
     * Get all clients with optional filtering and pagination.
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Client::query();

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('document_number', 'like', "%{$search}%");
            });
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }

        return $query->orderBy('name')->paginate($perPage);
    }

    /**
     * Create a new client.
     */
    public function create(array $data): Client
    {
        return Client::create($data);
    }

    /**
     * Update an existing client.
     */
    public function update(Client $client, array $data): Client
    {
        $client->update($data);
        return $client->fresh();
    }

    /**
     * Delete a client.
     */
    public function delete(Client $client): bool
    {
        return $client->delete();
    }

    /**
     * Get client by ID with invoices.
     */
    public function getWithInvoices(int $id): ?Client
    {
        return Client::with('invoices')->find($id);
    }

    /**
     * Toggle client active status.
     */
    public function toggleStatus(Client $client): Client
    {
        $client->update(['is_active' => !$client->is_active]);
        return $client->fresh();
    }

    /**
     * Get active clients for dropdown.
     */
    public function getActiveClients(): Collection
    {
        return Client::active()->orderBy('name')->get(['id', 'name', 'email']);
    }
}
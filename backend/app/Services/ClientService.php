<?php

namespace App\Services;

use App\Models\Client;
use App\Repositories\Contracts\ClientRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class ClientService
{
    protected ClientRepositoryInterface $clientRepository;

    public function __construct(ClientRepositoryInterface $clientRepository)
    {
        $this->clientRepository = $clientRepository;
    }

    /**
     * Get all clients with optional filtering and pagination.
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->clientRepository->getFilteredClients($filters, $perPage);
    }

    /**
     * Create a new client.
     */
    public function create(array $data): Client
    {
        $client = $this->clientRepository->create($data);

        Log::info('Client created', ['client_id' => $client->id]);

        return $client;
    }

    /**
     * Update an existing client.
     */
    public function update(int $id, array $data): Client
    {
        $client = $this->clientRepository->update($id, $data);

        Log::info('Client updated', ['client_id' => $id]);

        return $client;
    }

    /**
     * Delete a client.
     */
    public function delete(int $id): bool
    {
        $deleted = $this->clientRepository->delete($id);

        if ($deleted) {
            Log::info('Client deleted', ['client_id' => $id]);
        }

        return $deleted;
    }

    /**
     * Get client by ID with invoices.
     */
    public function getWithInvoices(int $id): ?Client
    {
        return $this->clientRepository->find($id, ['*'], ['invoices']);
    }

    /**
     * Toggle client active status.
     */
    public function toggleStatus($client): Client
    {
        if (is_int($client)) {
            $client = $this->clientRepository->find($client);
            if (!$client) {
                throw new \Exception('Cliente no encontrado');
            }
        }

        $client->is_active = !$client->is_active;
        $client->save();

        Log::info('Client status toggled', [
            'client_id' => $client->id,
            'new_status' => $client->is_active ? 'active' : 'inactive'
        ]);

        return $client;
    }

    /**
     * Get active clients for dropdown.
     */
    public function getActiveClients(): Collection
    {
        return $this->clientRepository->getActiveClients();
    }

    /**
     * Get client with invoices count.
     */
    public function getWithInvoicesCount(int $perPage = 15)
    {
        return $this->clientRepository->getWithInvoicesCount($perPage);
    }

    /**
     * Search clients.
     */
    public function search(string $search, int $perPage = 15)
    {
        return $this->clientRepository->searchClients($search, $perPage);
    }

    /**
     * Get client by ID.
     */
    public function getById(int $id): ?Client
    {
        return $this->clientRepository->find($id);
    }

    /**
     * Get client invoices.
     */
    public function getClientInvoices(int $clientId): Collection
    {
        $client = $this->clientRepository->find($clientId);

        if (!$client) {
            throw new \Exception('Cliente no encontrado');
        }

        return $client->invoices()->with(['items'])->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get client statistics.
     */
    public function getClientStatistics(int $clientId): array
    {
        $client = $this->clientRepository->find($clientId);

        if (!$client) {
            throw new \Exception('Cliente no encontrado');
        }

        $invoices = $client->invoices;

        return [
            'total_invoices' => $invoices->count(),
            'total_amount' => $invoices->sum('total'),
            'pending_invoices' => $invoices->where('status', 'pending')->count(),
            'paid_invoices' => $invoices->where('status', 'paid')->count(),
            'cancelled_invoices' => $invoices->where('status', 'cancelled')->count(),
            'overdue_invoices' => $invoices->where('status', 'pending')
                ->where('due_date', '<', now())->count(),
        ];
    }


}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Models\Client;
use App\Services\ClientService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    protected ClientService $clientService;

    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'is_active', 'document_type']);
        $perPage = $request->get('per_page', 15);

        $clients = $this->clientService->getAll($filters, $perPage);

        return response()->json($clients);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClientRequest $request): JsonResponse
    {
        $client = $this->clientService->create($request->validated());

        return response()->json([
            'message' => 'Client created successfully',
            'client' => $client
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client): JsonResponse
    {
        $clientWithInvoices = $this->clientService->getWithInvoices($client->id);

        return response()->json($clientWithInvoices);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClientRequest $request, Client $client): JsonResponse
    {
        $updatedClient = $this->clientService->update($client, $request->validated());

        return response()->json([
            'message' => 'Client updated successfully',
            'client' => $updatedClient
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client): JsonResponse
    {
        if ($client->invoices()->exists()) {
            return response()->json([
                'message' => 'Cannot delete client with existing invoices'
            ], 400);
        }

        $this->clientService->delete($client);

        return response()->json([
            'message' => 'Client deleted successfully'
        ]);
    }

    /**
     * Toggle client active status.
     */
    public function toggleStatus(Client $client): JsonResponse
    {
        $updatedClient = $this->clientService->toggleStatus($client);

        return response()->json([
            'message' => 'Client status updated successfully',
            'client' => $updatedClient
        ]);
    }

    /**
     * Get active clients for dropdown.
     */
    public function active(): JsonResponse
    {
        $clients = $this->clientService->getActiveClients();

        return response()->json($clients);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreClientRequest;
use App\Http\Requests\Client\UpdateClientRequest;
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
        try {
            $filters = $request->only(['search', 'is_active', 'document_type']);
            $perPage = $request->get('per_page', 15);

            $clients = $this->clientService->getAll($filters, $perPage);

            return response()->json([
                'message' => 'Clientes obtenidos exitosamente',
                'data' => $clients
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener los clientes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request): JsonResponse
    {
        try {
            $client = $this->clientService->create($request->validated());

            return response()->json([
                'message' => 'Cliente creado exitosamente',
                'data' => $client
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear el cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client): JsonResponse
    {
        try {
            // Load the client with its invoices
            $client->load('invoices');

            return response()->json([
                'message' => 'Cliente obtenido exitosamente',
                'data' => $client
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener el cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, Client $client): JsonResponse
    {
        try {
            $updatedClient = $this->clientService->update($client->id, $request->validated());

            return response()->json([
                'message' => 'Cliente actualizado exitosamente',
                'data' => $updatedClient
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar el cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client): JsonResponse
    {
        try {
            if ($client->invoices()->exists()) {
                return response()->json([
                    'message' => 'No se puede eliminar un cliente con facturas existentes'
                ], 400);
            }

            $this->clientService->delete($client->id);

            return response()->json([
                'message' => 'Cliente eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar el cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle client active status.
     */
    public function toggleStatus(Client $client): JsonResponse
    {
        try {
            $updatedClient = $this->clientService->toggleStatus($client);

            return response()->json([
                'message' => 'Estado del cliente actualizado exitosamente',
                'data' => $updatedClient
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al cambiar el estado del cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active clients for dropdown.
     */
    public function active(): JsonResponse
    {
        try {
            $clients = $this->clientService->getActiveClients();

            return response()->json([
                'message' => 'Clientes activos obtenidos exitosamente',
                'data' => $clients
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener los clientes activos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get client invoices.
     */
    public function invoices(Client $client): JsonResponse
    {
        try {
            $invoices = $this->clientService->getClientInvoices($client->id);

            return response()->json([
                'message' => 'Facturas del cliente obtenidas exitosamente',
                'data' => $invoices
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las facturas del cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get client statistics.
     */
    public function statistics(Client $client): JsonResponse
    {
        try {
            $stats = $this->clientService->getClientStatistics($client->id);

            return response()->json([
                'message' => 'Estadísticas del cliente obtenidas exitosamente',
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las estadísticas del cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

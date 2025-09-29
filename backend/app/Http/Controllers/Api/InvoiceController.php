<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Services\CacheService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    protected InvoiceService $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['search', 'status', 'client_id', 'user_id', 'date_from', 'date_to']);
            $perPage = $request->get('per_page', 15);

            $invoices = $this->invoiceService->getAll($filters, $perPage);

            return response()->json([
                'message' => 'Facturas obtenidas exitosamente',
                'data' => $invoices
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las facturas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InvoiceRequest $request): JsonResponse
    {
        try {
            $invoice = $this->invoiceService->create($request->validated(), $request->user());

            // Clear cache after creating invoice
            CacheService::clearInvoiceCache();

            return response()->json([
                'message' => 'Factura creada exitosamente',
                'data' => $invoice->load(['client', 'user', 'items', 'attachments'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear la factura',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice): JsonResponse
    {
        try {
            $invoiceWithRelations = $this->invoiceService->getWithRelations($invoice->id);

            return response()->json([
                'message' => 'Factura obtenida exitosamente',
                'data' => $invoiceWithRelations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener la factura',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InvoiceRequest $request, Invoice $invoice): JsonResponse
    {
        try {
            $updatedInvoice = $this->invoiceService->update($invoice, $request->validated());

            // Clear cache after updating invoice
            CacheService::clearInvoiceCache();

            return response()->json([
                'message' => 'Factura actualizada exitosamente',
                'data' => $updatedInvoice->load(['client', 'user', 'items', 'attachments'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar la factura',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice): JsonResponse
    {
        try {
            if ($invoice->status === 'paid') {
                return response()->json([
                    'message' => 'No se pueden eliminar facturas pagadas'
                ], 400);
            }

            $this->invoiceService->delete($invoice);

            // Clear cache after deleting invoice
            CacheService::clearInvoiceCache();

            return response()->json([
                'message' => 'Factura eliminada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar la factura',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change invoice status.
     */
    public function changeStatus(Request $request, Invoice $invoice): JsonResponse
    {
        try {
            $request->validate([
                'status' => 'required|in:draft,sent,paid,overdue,cancelled'
            ]);

            $updatedInvoice = $this->invoiceService->changeStatus($invoice, $request->status);

            return response()->json([
                'message' => 'Estado de la factura actualizado exitosamente',
                'data' => $updatedInvoice->load(['client', 'user', 'items', 'attachments'])
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Datos de validación incorrectos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al cambiar el estado de la factura',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark invoice as paid.
     */
    public function markAsPaid(Invoice $invoice): JsonResponse
    {
        try {
            $updatedInvoice = $this->invoiceService->markAsPaid($invoice);

            return response()->json([
                'message' => 'Factura marcada como pagada exitosamente',
                'data' => $updatedInvoice->load(['client', 'user', 'items', 'attachments'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al marcar la factura como pagada',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark invoice as sent.
     */
    public function markAsSent(Invoice $invoice): JsonResponse
    {
        try {
            $updatedInvoice = $this->invoiceService->markAsSent($invoice);

            return response()->json([
                'message' => 'Factura marcada como enviada exitosamente',
                'data' => $updatedInvoice->load(['client', 'user', 'items', 'attachments'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al marcar la factura como enviada',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel invoice.
     */
    public function cancel(Invoice $invoice): JsonResponse
    {
        try {
            $updatedInvoice = $this->invoiceService->cancel($invoice);

            return response()->json([
                'message' => 'Factura cancelada exitosamente',
                'data' => $updatedInvoice->load(['client', 'user', 'items', 'attachments'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al cancelar la factura',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get invoice statistics.
     */
    public function statistics(): JsonResponse
    {
        try {
            $statistics = $this->invoiceService->getStatistics();

            return response()->json([
                'message' => 'Estadísticas obtenidas exitosamente',
                'data' => $statistics
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las estadísticas',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

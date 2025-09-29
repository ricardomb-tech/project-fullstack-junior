<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Services\CacheService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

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
            // Check if invoice can be edited
            if (!$invoice->canBeEdited()) {
                return response()->json([
                    'message' => 'Esta factura no puede ser editada debido a su estado actual',
                    'status' => $invoice->status
                ], 422);
            }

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
                'status' => 'required|in:draft,pending,sent,paid,overdue,cancelled'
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
     * Get invoice edit permissions.
     */
    public function getEditPermissions(Invoice $invoice): JsonResponse
    {
        try {
            return response()->json([
                'message' => 'Permisos de edición obtenidos exitosamente',
                'data' => [
                    'can_be_edited' => $invoice->canBeEdited(),
                    'can_be_fully_edited' => $invoice->canBeFullyEdited(),
                    'can_be_limited_edited' => $invoice->canBeLimitedEdited(),
                    'editable_fields' => $invoice->getEditableFields(),
                    'can_be_cancelled' => $invoice->canBeCancelled(),
                    'status' => $invoice->status,
                    'is_paid' => $invoice->isPaid(),
                    'is_overdue' => $invoice->isOverdue()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener permisos de edición',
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

    /**
     * Generate and download invoice PDF.
     */
    public function downloadPdf(string $id): Response
    {
        try {
            \Log::info('PDF: Iniciando descarga', ['id' => $id]);
            $invoice = $this->invoiceService->getWithRelations($id);
            \Log::info('PDF: Factura obtenida', ['invoice' => $invoice]);

            if (!$invoice) {
                \Log::error('PDF: Factura no encontrada', ['id' => $id]);
                return response()->json([
                    'message' => 'Factura no encontrada'
                ], 404);
            }

            // Invoice is already loaded with relationships
            \Log::info('PDF: Generando PDF');
            $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));

            // Set paper size and orientation
            $pdf->setPaper('a4', 'portrait');
            \Log::info('PDF: Papel y orientación establecidos');

            // Set options for better rendering
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'defaultFont' => 'Arial',
                'isFontSubsettingEnabled' => true,
            ]);
            \Log::info('PDF: Opciones de renderizado establecidas');

            $filename = 'factura-' . $invoice->invoice_number . '.pdf';
            \Log::info('PDF: Nombre de archivo generado', ['filename' => $filename]);

            $response = $pdf->download($filename);
            \Log::info('PDF: PDF generado y enviado');
            return $response;

        } catch (\Exception $e) {
            \Log::error('PDF: Error al generar el PDF', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'message' => 'Error al generar el PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Stream invoice PDF for preview.
     */
    public function previewPdf(string $id): Response
    {
        try {
            $invoice = $this->invoiceService->getWithRelations($id);

            if (!$invoice) {
                return response()->json([
                    'message' => 'Factura no encontrada'
                ], 404);
            }

            // Invoice is already loaded with relationships

            // Generate PDF
            $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));

            // Set paper size and orientation
            $pdf->setPaper('a4', 'portrait');

            // Set options for better rendering
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'defaultFont' => 'Arial',
                'isFontSubsettingEnabled' => true,
            ]);

            return $pdf->stream('factura-' . $invoice->invoice_number . '.pdf');

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al generar el PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

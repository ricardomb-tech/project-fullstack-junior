<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use App\Services\InvoiceService;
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
        $filters = $request->only(['search', 'status', 'client_id', 'user_id', 'date_from', 'date_to']);
        $perPage = $request->get('per_page', 15);

        $invoices = $this->invoiceService->getAll($filters, $perPage);

        return response()->json($invoices);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InvoiceRequest $request): JsonResponse
    {
        $invoice = $this->invoiceService->create($request->validated(), $request->user());

        return response()->json([
            'message' => 'Invoice created successfully',
            'invoice' => $invoice->load(['client', 'user'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice): JsonResponse
    {
        $invoiceWithRelations = $this->invoiceService->getWithRelations($invoice->id);

        return response()->json($invoiceWithRelations);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InvoiceRequest $request, Invoice $invoice): JsonResponse
    {
        $updatedInvoice = $this->invoiceService->update($invoice, $request->validated());

        return response()->json([
            'message' => 'Invoice updated successfully',
            'invoice' => $updatedInvoice->load(['client', 'user'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice): JsonResponse
    {
        if ($invoice->status === 'paid') {
            return response()->json([
                'message' => 'Cannot delete paid invoices'
            ], 400);
        }

        $this->invoiceService->delete($invoice);

        return response()->json([
            'message' => 'Invoice deleted successfully'
        ]);
    }

    /**
     * Change invoice status.
     */
    public function changeStatus(Request $request, Invoice $invoice): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:draft,sent,paid,overdue,cancelled'
        ]);

        $updatedInvoice = $this->invoiceService->changeStatus($invoice, $request->status);

        return response()->json([
            'message' => 'Invoice status updated successfully',
            'invoice' => $updatedInvoice->load(['client', 'user'])
        ]);
    }

    /**
     * Mark invoice as paid.
     */
    public function markAsPaid(Invoice $invoice): JsonResponse
    {
        $updatedInvoice = $this->invoiceService->markAsPaid($invoice);

        return response()->json([
            'message' => 'Invoice marked as paid successfully',
            'invoice' => $updatedInvoice->load(['client', 'user'])
        ]);
    }

    /**
     * Mark invoice as sent.
     */
    public function markAsSent(Invoice $invoice): JsonResponse
    {
        $updatedInvoice = $this->invoiceService->markAsSent($invoice);

        return response()->json([
            'message' => 'Invoice marked as sent successfully',
            'invoice' => $updatedInvoice->load(['client', 'user'])
        ]);
    }

    /**
     * Cancel invoice.
     */
    public function cancel(Invoice $invoice): JsonResponse
    {
        $updatedInvoice = $this->invoiceService->cancel($invoice);

        return response()->json([
            'message' => 'Invoice cancelled successfully',
            'invoice' => $updatedInvoice->load(['client', 'user'])
        ]);
    }

    /**
     * Get invoice statistics.
     */
    public function statistics(): JsonResponse
    {
        $statistics = $this->invoiceService->getStatistics();

        return response()->json($statistics);
    }
}

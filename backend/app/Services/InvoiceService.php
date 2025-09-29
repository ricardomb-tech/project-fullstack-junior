<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoiceAttachment;
use App\Models\User;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InvoiceService
{
    protected InvoiceRepositoryInterface $invoiceRepository;

    public function __construct(InvoiceRepositoryInterface $invoiceRepository)
    {
        $this->invoiceRepository = $invoiceRepository;
    }

    /**
     * Get all invoices with optional filtering and pagination.
     */
    public function getAll(array $filters = [], string $sort = 'created_at', string $direction = 'desc', int $perPage = 15): LengthAwarePaginator
    {
        return $this->invoiceRepository->getFilteredInvoices($filters, $sort, $direction, $perPage);
    }

    /**
     * Create a new invoice with items and attachments.
     */
    public function create(array $data, User $user): Invoice
    {
        return DB::transaction(function () use ($data, $user) {
            // Prepare invoice data
            $invoiceData = [
                'invoice_number' => $data['invoice_number'] ?? Invoice::generateInvoiceNumber(),
                'client_id' => $data['client_id'],
                'user_id' => $user->id,
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'],
                'description' => $data['description'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => $data['status'] ?? 'draft',
                'subtotal' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
            ];

            // Create invoice
            $invoice = $this->invoiceRepository->create($invoiceData);

            // Add items if provided
            if (!empty($data['items'])) {
                $this->addItemsToInvoice($invoice, $data['items']);
            }

            // Handle file uploads if provided
            if (!empty($data['attachments'])) {
                $this->addAttachmentsToInvoice($invoice, $data['attachments']);
            }

            // Recalculate totals
            $this->recalculateInvoiceTotals($invoice);

            Log::info('Invoice created', ['invoice_id' => $invoice->id, 'user_id' => $user->id]);

            return $invoice->fresh(['client', 'user', 'items', 'attachments']);
        });
    }

    /**
     * Update an existing invoice.
     */
    public function update(Invoice $invoice, array $data): Invoice
    {
        return DB::transaction(function () use ($invoice, $data) {
            // Check if invoice can be edited
            if (!$invoice->canBeEdited()) {
                throw new \Exception('Esta factura no puede ser editada debido a su estado actual.');
            }

            // Get editable fields based on invoice status
            $editableFields = $invoice->getEditableFields();
            $invoiceData = [];

            // Only update allowed fields
            if (in_array('client_id', $editableFields) && isset($data['client_id'])) {
                $invoiceData['client_id'] = $data['client_id'];
            }
            if (in_array('issue_date', $editableFields) && isset($data['issue_date'])) {
                $invoiceData['issue_date'] = $data['issue_date'];
            }
            if (in_array('due_date', $editableFields) && isset($data['due_date'])) {
                $invoiceData['due_date'] = $data['due_date'];
            }
            if (in_array('description', $editableFields) && isset($data['description'])) {
                $invoiceData['description'] = $data['description'];
            }
            if (in_array('notes', $editableFields) && isset($data['notes'])) {
                $invoiceData['notes'] = $data['notes'];
            }
            if (in_array('status', $editableFields) && isset($data['status'])) {
                $invoiceData['status'] = $data['status'];
            }

            // Update invoice data
            if (!empty($invoiceData)) {
                $invoice->update($invoiceData);
            }

            // Update items only if allowed
            if (in_array('items', $editableFields) && isset($data['items'])) {
                $this->updateInvoiceItems($invoice, $data['items']);
            }

            // Handle new attachments if provided
            if (!empty($data['attachments'])) {
                $this->addAttachmentsToInvoice($invoice, $data['attachments']);
            }

            // Recalculate totals
            $this->recalculateInvoiceTotals($invoice);

            Log::info('Invoice updated', ['invoice_id' => $invoice->id]);

            return $invoice->fresh(['client', 'user', 'items', 'attachments']);
        });
    }

    /**
     * Delete an invoice.
     */
    public function delete(Invoice $invoice): bool
    {
        // Delete associated files
        foreach ($invoice->attachments as $attachment) {
            Storage::delete($attachment->file_path);
        }

        $deleted = $invoice->delete();

        if ($deleted) {
            Log::info('Invoice deleted', ['invoice_id' => $invoice->id]);
        }

        return $deleted;
    }

    /**
     * Change invoice status.
     */
    public function changeStatus(Invoice $invoice, string $status): Invoice
    {
        $oldStatus = $invoice->status;

        $invoice->update(['status' => $status]);

        // Dispatch event for logging and other listeners
        \App\Events\InvoiceStatusChanged::dispatch(
            $invoice,
            $oldStatus,
            $status,
            auth()->id()
        );

        return $invoice;
    }    /**
     * Get invoice by ID with relationships.
     */
    public function getWithRelations(int $id): ?Invoice
    {
        return $this->invoiceRepository->find($id, ['*'], ['client', 'user', 'items', 'attachments']);
    }

    /**
     * Get invoice statistics.
     */
    public function getStatistics(): array
    {
        return $this->invoiceRepository->getStatistics();
    }

    /**
     * Get recent invoices (cached).
     */
    public function getRecentInvoices(int $limit = 10)
    {
        return $this->invoiceRepository->getRecentInvoices($limit);
    }

    /**
     * Mark invoice as paid.
     */
    public function markAsPaid(Invoice $invoice): Invoice
    {
        return $this->changeStatus($invoice, 'paid');
    }

    /**
     * Mark invoice as sent.
     */
    public function markAsSent(Invoice $invoice): Invoice
    {
        return $this->changeStatus($invoice, 'sent');
    }

    /**
     * Cancel invoice.
     */
    public function cancel(Invoice $invoice): Invoice
    {
        return $this->changeStatus($invoice, 'cancelled');
    }

    /**
     * Add items to invoice.
     */
    private function addItemsToInvoice(Invoice $invoice, array $items): void
    {
        foreach ($items as $itemData) {
            // Handle both 'price' and 'unit_price' field names for compatibility
            $unitPrice = $itemData['unit_price'] ?? $itemData['price'] ?? 0;

            $item = new InvoiceItem([
                'name' => $itemData['description'], // Use description as name
                'description' => $itemData['description'] ?? null,
                'quantity' => $itemData['quantity'],
                'unit_price' => $unitPrice,
                'tax_rate' => $itemData['tax_rate'] ?? 19.00,
            ]);

            // Calculate amounts
            $item->subtotal = $item->calculateSubtotal();
            $item->tax_amount = $item->calculateTaxAmount();
            $item->total = $item->calculateTotal();

            $invoice->items()->save($item);
        }
    }

    /**
     * Update invoice items.
     */
    private function updateInvoiceItems(Invoice $invoice, array $items): void
    {
        // Delete existing items
        $invoice->items()->delete();

        // Add new items
        $this->addItemsToInvoice($invoice, $items);
    }

    /**
     * Add attachments to invoice.
     */
    private function addAttachmentsToInvoice(Invoice $invoice, array $attachments): void
    {
        foreach ($attachments as $file) {
            if ($file instanceof UploadedFile) {
                $this->storeAttachment($invoice, $file);
            }
        }
    }

    /**
     * Store file attachment.
     */
    private function storeAttachment(Invoice $invoice, UploadedFile $file): InvoiceAttachment
    {
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('invoices/' . $invoice->id, $fileName, 'public');

        $fileType = $this->determineFileType($file->getMimeType());

        return InvoiceAttachment::create([
            'invoice_id' => $invoice->id,
            'original_name' => $file->getClientOriginalName(),
            'file_name' => $fileName,
            'file_path' => $filePath,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'file_type' => $fileType,
            'is_primary' => $invoice->attachments()->count() === 0, // First attachment is primary
        ]);
    }

    /**
     * Determine file type from MIME type.
     */
    private function determineFileType(string $mimeType): string
    {
        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        }

        return 'pdf';
    }

    /**
     * Recalculate invoice totals based on items.
     */
    private function recalculateInvoiceTotals(Invoice $invoice): void
    {
        $totals = $invoice->calculateTotals();

        $invoice->update([
            'subtotal' => $totals['subtotal'],
            'tax_amount' => $totals['tax_amount'],
            'total_amount' => $totals['total_amount'],
        ]);
    }
}

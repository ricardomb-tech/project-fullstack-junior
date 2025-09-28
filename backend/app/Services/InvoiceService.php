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
    public function update(int $id, array $data): Invoice
    {
        return DB::transaction(function () use ($id, $data) {
            $invoice = $this->invoiceRepository->findOrFail($id, ['*'], ['items', 'attachments']);

            // Update basic invoice data
            $invoiceData = [
                'client_id' => $data['client_id'] ?? $invoice->client_id,
                'issue_date' => $data['issue_date'] ?? $invoice->issue_date,
                'due_date' => $data['due_date'] ?? $invoice->due_date,
                'description' => $data['description'] ?? $invoice->description,
                'notes' => $data['notes'] ?? $invoice->notes,
                'status' => $data['status'] ?? $invoice->status,
            ];

            $invoice = $this->invoiceRepository->update($id, $invoiceData);

            // Update items if provided
            if (isset($data['items'])) {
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
    public function delete(int $id): bool
    {
        $invoice = $this->invoiceRepository->findOrFail($id, ['*'], ['attachments']);

        // Delete associated files
        foreach ($invoice->attachments as $attachment) {
            Storage::delete($attachment->file_path);
        }

        $deleted = $this->invoiceRepository->delete($id);

        if ($deleted) {
            Log::info('Invoice deleted', ['invoice_id' => $id]);
        }

        return $deleted;
    }

    /**
     * Change invoice status.
     */
    public function changeStatus(int $id, string $status): Invoice
    {
        $invoice = $this->invoiceRepository->findOrFail($id);
        $oldStatus = $invoice->status;

        $updatedInvoice = $this->invoiceRepository->updateStatus($id, $status);

        // Dispatch event for logging and other listeners
        \App\Events\InvoiceStatusChanged::dispatch(
            $updatedInvoice,
            $oldStatus,
            $status,
            auth()->id()
        );

        return $updatedInvoice;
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
    public function markAsPaid(int $id): Invoice
    {
        return $this->changeStatus($id, 'paid');
    }

    /**
     * Mark invoice as sent.
     */
    public function markAsSent(int $id): Invoice
    {
        return $this->changeStatus($id, 'sent');
    }

    /**
     * Cancel invoice.
     */
    public function cancel(int $id): Invoice
    {
        return $this->changeStatus($id, 'cancelled');
    }

    /**
     * Add items to invoice.
     */
    private function addItemsToInvoice(Invoice $invoice, array $items): void
    {
        foreach ($items as $itemData) {
            $item = new InvoiceItem([
                'name' => $itemData['name'],
                'description' => $itemData['description'] ?? null,
                'quantity' => $itemData['quantity'],
                'unit_price' => $itemData['unit_price'],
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

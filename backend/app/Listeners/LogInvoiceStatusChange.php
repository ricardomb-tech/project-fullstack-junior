<?php

namespace App\Listeners;

use App\Events\InvoiceStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class LogInvoiceStatusChange implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(InvoiceStatusChanged $event): void
    {
        $logData = [
            'invoice_id' => $event->invoice->id,
            'invoice_number' => $event->invoice->invoice_number,
            'client_name' => $event->invoice->client->name ?? 'Unknown',
            'old_status' => $event->oldStatus,
            'new_status' => $event->newStatus,
            'user_id' => $event->userId,
            'total_amount' => $event->invoice->total_amount,
            'timestamp' => now()->toISOString(),
        ];

        Log::channel('invoices')->info('Invoice status changed', $logData);

        // Additional logging for critical status changes
        if ($event->newStatus === 'paid') {
            Log::channel('invoices')->notice('Invoice payment received', [
                'invoice_number' => $event->invoice->invoice_number,
                'amount' => $event->invoice->total_amount,
                'client' => $event->invoice->client->name ?? 'Unknown',
            ]);
        }

        if ($event->newStatus === 'overdue') {
            Log::channel('invoices')->warning('Invoice is now overdue', [
                'invoice_number' => $event->invoice->invoice_number,
                'due_date' => $event->invoice->due_date->toDateString(),
                'amount' => $event->invoice->total_amount,
                'client' => $event->invoice->client->name ?? 'Unknown',
            ]);
        }

        if ($event->newStatus === 'cancelled') {
            Log::channel('invoices')->alert('Invoice cancelled', [
                'invoice_number' => $event->invoice->invoice_number,
                'amount' => $event->invoice->total_amount,
                'client' => $event->invoice->client->name ?? 'Unknown',
                'reason' => 'Status changed to cancelled',
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(InvoiceStatusChanged $event, \Throwable $exception): void
    {
        Log::error('Failed to log invoice status change', [
            'invoice_id' => $event->invoice->id,
            'error' => $exception->getMessage(),
        ]);
    }
}

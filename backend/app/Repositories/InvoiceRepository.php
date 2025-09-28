<?php

namespace App\Repositories;

use App\Models\Invoice;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class InvoiceRepository extends BaseRepository implements InvoiceRepositoryInterface
{
    public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }

    /**
     * Get invoices with filters and sorting.
     */
    public function getFilteredInvoices(array $filters = [], string $sort = 'created_at', string $direction = 'desc', int $perPage = 15)
    {
        $query = $this->model->with(['client', 'user', 'items', 'attachments']);

        // Apply filters
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['client_id'])) {
            $query->where('client_id', $filters['client_id']);
        }

        if (!empty($filters['invoice_number'])) {
            $query->where('invoice_number', 'like', '%' . $filters['invoice_number'] . '%');
        }

        if (!empty($filters['start_date'])) {
            $query->whereDate('issue_date', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('issue_date', '<=', $filters['end_date']);
        }

        if (!empty($filters['due_start_date'])) {
            $query->whereDate('due_date', '>=', $filters['due_start_date']);
        }

        if (!empty($filters['due_end_date'])) {
            $query->whereDate('due_date', '<=', $filters['due_end_date']);
        }

        if (!empty($filters['min_amount'])) {
            $query->where('total_amount', '>=', $filters['min_amount']);
        }

        if (!empty($filters['max_amount'])) {
            $query->where('total_amount', '<=', $filters['max_amount']);
        }

        // Apply sorting
        $allowedSorts = ['created_at', 'due_date', 'issue_date', 'total_amount', 'invoice_number'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    /**
     * Get invoice statistics.
     */
    public function getStatistics()
    {
        return Cache::remember('invoice_statistics', 300, function () {
            return [
                'total_invoices' => $this->model->count(),
                'total_amount' => $this->model->sum('total_amount'),
                'paid_invoices' => $this->model->where('status', 'paid')->count(),
                'paid_amount' => $this->model->where('status', 'paid')->sum('total_amount'),
                'pending_invoices' => $this->model->where('status', 'sent')->count(),
                'pending_amount' => $this->model->where('status', 'sent')->sum('total_amount'),
                'overdue_invoices' => $this->model->where('status', 'overdue')->count(),
                'overdue_amount' => $this->model->where('status', 'overdue')->sum('total_amount'),
                'draft_invoices' => $this->model->where('status', 'draft')->count(),
                'monthly_stats' => $this->getMonthlyStats(),
            ];
        });
    }

    /**
     * Get overdue invoices.
     */
    public function getOverdueInvoices()
    {
        return $this->model->with(['client', 'user'])
            ->where('status', 'overdue')
            ->orWhere(function ($query) {
                $query->where('due_date', '<', now())
                      ->whereNotIn('status', ['paid', 'cancelled']);
            })
            ->orderBy('due_date', 'asc')
            ->get();
    }

    /**
     * Get recent invoices for caching.
     */
    public function getRecentInvoices(int $limit = 10)
    {
        return Cache::remember('recent_invoices', 600, function () use ($limit) {
            return $this->model->with(['client', 'user'])
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Update invoice status.
     */
    public function updateStatus(int $id, string $status)
    {
        $invoice = $this->findOrFail($id);
        $invoice->update(['status' => $status]);

        // Clear cache when status changes
        Cache::forget('invoice_statistics');
        Cache::forget('recent_invoices');

        return $invoice->fresh();
    }

    /**
     * Get invoices by client.
     */
    public function getByClient(int $clientId, int $perPage = 15)
    {
        return $this->model->with(['user', 'items', 'attachments'])
            ->where('client_id', $clientId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get invoices by date range.
     */
    public function getByDateRange(string $startDate, string $endDate, int $perPage = 15)
    {
        return $this->model->with(['client', 'user', 'items'])
            ->whereBetween('issue_date', [$startDate, $endDate])
            ->orderBy('issue_date', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get monthly statistics.
     */
    private function getMonthlyStats()
    {
        // Use PostgreSQL compatible date formatting
        return $this->model->select(
            DB::raw("TO_CHAR(issue_date, 'YYYY-MM') as month"),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(total_amount) as total')
        )
        ->where('issue_date', '>=', now()->subMonths(12))
        ->groupBy('month')
        ->orderBy('month', 'desc')
        ->get();
    }
}

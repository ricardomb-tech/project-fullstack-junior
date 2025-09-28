<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     */
    public function stats()
    {
        try {
            $stats = [
                'total_clients' => Client::count(),
                'active_clients' => Client::where('is_active', true)->count(),
                'total_invoices' => Invoice::count(),
                'pending_invoices' => Invoice::where('status', 'pending')->count(),
                'paid_invoices' => Invoice::where('status', 'paid')->count(),
                'overdue_invoices' => Invoice::where('status', 'pending')
                    ->where('due_date', '<', now())
                    ->count(),
                'total_revenue' => Invoice::where('status', 'paid')->sum('total_amount') ?: 0,
                'pending_amount' => Invoice::where('status', 'pending')->sum('total_amount') ?: 0,
                'this_month_revenue' => Invoice::where('status', 'paid')
                    ->whereYear('created_at', now()->year)
                    ->whereMonth('created_at', now()->month)
                    ->sum('total_amount') ?: 0,
                'last_month_revenue' => Invoice::where('status', 'paid')
                    ->whereYear('created_at', now()->subMonth()->year)
                    ->whereMonth('created_at', now()->subMonth()->month)
                    ->sum('total_amount') ?: 0,
            ];

            // Calculate growth percentage
            $stats['revenue_growth'] = 0;
            if ($stats['last_month_revenue'] > 0) {
                $stats['revenue_growth'] = (($stats['this_month_revenue'] - $stats['last_month_revenue']) / $stats['last_month_revenue']) * 100;
            }

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving dashboard statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get recent activity/invoices
     */
    public function recentActivity(Request $request)
    {
        try {
            $limit = $request->get('limit', 10);

            $recentInvoices = Invoice::with('client')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($invoice) {
                    return [
                        'id' => $invoice->id,
                        'type' => 'invoice',
                        'invoice_number' => $invoice->invoice_number,
                        'client_name' => $invoice->client ? $invoice->client->name : 'Sin cliente',
                        'total' => $invoice->total_amount,
                        'status' => $invoice->status,
                        'created_at' => $invoice->created_at,
                        'formatted_date' => $invoice->created_at->diffForHumans(),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $recentInvoices
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving recent activity',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get dashboard summary (stats + recent activity)
     */
    public function index()
    {
        try {
            // Get basic stats directly
            $stats = [
                'total_clients' => Client::count(),
                'active_clients' => Client::where('is_active', true)->count(),
                'total_invoices' => Invoice::count(),
                'pending_invoices' => Invoice::where('status', 'pending')->count(),
                'paid_invoices' => Invoice::where('status', 'paid')->count(),
                'overdue_invoices' => Invoice::where('status', 'pending')
                    ->where('due_date', '<', now())
                    ->count(),
                'total_revenue' => Invoice::where('status', 'paid')->sum('total_amount') ?: 0,
                'pending_amount' => Invoice::where('status', 'pending')->sum('total_amount') ?: 0,
            ];

            // Get recent activity directly
            $recentActivity = Invoice::with('client')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($invoice) {
                    return [
                        'id' => $invoice->id,
                        'type' => 'invoice',
                        'invoice_number' => $invoice->invoice_number,
                        'client_name' => $invoice->client ? $invoice->client->name : 'Sin cliente',
                        'total' => $invoice->total_amount,
                        'status' => $invoice->status,
                        'created_at' => $invoice->created_at,
                        'formatted_date' => $invoice->created_at->diffForHumans(),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'stats' => $stats,
                    'recent_activity' => $recentActivity
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

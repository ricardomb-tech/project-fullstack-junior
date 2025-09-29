<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RoleDashboardController extends Controller
{
    /**
     * Admin Dashboard - Vista completa del sistema
     */
    public function adminDashboard(Request $request)
    {
        try {
            $stats = [
                'total_users' => User::count(),
                'total_clients' => Client::count(),
                'total_invoices' => Invoice::count(),
                'total_revenue' => Invoice::where('status', 'paid')->sum('total'),
                'pending_invoices' => Invoice::where('status', 'pending')->count(),
                'overdue_invoices' => Invoice::where('status', 'overdue')->count(),
                'pending_role_requests' => User::whereNotNull('role_request')->where('role_approved', false)->count(),
            ];

            $recent_activity = [
                'recent_users' => User::latest()->take(5)->select(['id', 'name', 'email', 'role', 'created_at'])->get(),
                'recent_invoices' => Invoice::with(['client:id,name'])
                    ->latest()
                    ->take(5)
                    ->select(['id', 'client_id', 'total', 'status', 'created_at'])
                    ->get(),
                'pending_role_requests' => User::whereNotNull('role_request')
                    ->where('role_approved', false)
                    ->select(['id', 'name', 'email', 'role_request', 'created_at'])
                    ->get(),
            ];

            $monthly_stats = Invoice::selectRaw('
                MONTH(created_at) as month,
                COUNT(*) as count,
                SUM(total) as revenue
            ')
                ->whereYear('created_at', now()->year)
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            return response()->json([
                'stats' => $stats,
                'recent_activity' => $recent_activity,
                'monthly_stats' => $monthly_stats,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error loading admin dashboard'], 500);
        }
    }

    /**
     * Employee Dashboard - Vista de empleado
     */
    public function employeeDashboard(Request $request)
    {
        try {
            $user = Auth::user();

            $stats = [
                'myInvoices' => Invoice::where('user_id', $user->id)->count(),
                'thisMonth' => Invoice::where('user_id', $user->id)
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->sum('total_amount'), // Cambio: sum en lugar de count para mostrar el monto
                'pending' => Invoice::where('user_id', $user->id)->where('status', 'pending')->count(),
                'totalRevenue' => Invoice::where('user_id', $user->id)->where('status', 'paid')->sum('total_amount'),
                'totalClients' => Client::count(),
            ];

            $recent_invoices = Invoice::with(['client:id,name,email'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(10)
                ->select(['id', 'client_id', 'invoice_number', 'total_amount', 'status', 'created_at'])
                ->get()
                ->map(function ($invoice) {
                    return [
                        'id' => $invoice->id,
                        'invoice_number' => $invoice->invoice_number,
                        'client' => $invoice->client,
                        'total' => $invoice->total_amount,
                        'status' => $invoice->status,
                        'created_at' => $invoice->created_at,
                    ];
                });

            $clients = Client::where('is_active', true)
                ->select(['id', 'name', 'email'])
                ->take(5)
                ->get();

            return response()->json([
                'stats' => $stats,
                'recent_invoices' => $recent_invoices,
                'clients' => $clients,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error loading employee dashboard: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Customer Dashboard - Vista de cliente
     */
    public function customerDashboard(Request $request)
    {
        try {
            $user = Auth::user();

            // Buscar el cliente asociado a este usuario
            $client = Client::where('email', $user->email)->first();

            if (!$client) {
                return response()->json(['error' => 'Cliente no encontrado'], 404);
            }

            $stats = [
                'total_invoices' => Invoice::where('client_id', $client->id)->count(),
                'paid_invoices' => Invoice::where('client_id', $client->id)->where('status', 'paid')->count(),
                'pending_invoices' => Invoice::where('client_id', $client->id)->where('status', 'pending')->count(),
                'overdue_invoices' => Invoice::where('client_id', $client->id)->where('status', 'overdue')->count(),
                'total_paid' => Invoice::where('client_id', $client->id)->where('status', 'paid')->sum('total'),
                'total_pending' => Invoice::where('client_id', $client->id)->whereIn('status', ['pending', 'overdue'])->sum('total'),
            ];

            $recent_invoices = Invoice::where('client_id', $client->id)
                ->latest()
                ->take(10)
                ->select(['id', 'total', 'status', 'due_date', 'created_at'])
                ->get();

            $overdue_invoices = Invoice::where('client_id', $client->id)
                ->where('status', 'overdue')
                ->select(['id', 'total', 'due_date'])
                ->get();

            return response()->json([
                'stats' => $stats,
                'recent_invoices' => $recent_invoices,
                'overdue_invoices' => $overdue_invoices,
                'client_info' => [
                    'name' => $client->name,
                    'email' => $client->email,
                    'phone' => $client->phone,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error loading customer dashboard'], 500);
        }
    }

    /**
     * Accountant Dashboard - Vista de contador
     */
    public function accountantDashboard(Request $request)
    {
        try {
            $period = $request->input('period', 'this_month');

            $dateFilter = match ($period) {
                'last_month' => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
                'this_quarter' => [now()->startOfQuarter(), now()->endOfQuarter()],
                'this_year' => [now()->startOfYear(), now()->endOfYear()],
                default => [now()->startOfMonth(), now()->endOfMonth()], // this_month
            };

            $stats = [
                'total_revenue' => Invoice::where('status', 'paid')
                    ->whereBetween('created_at', $dateFilter)
                    ->sum('total'),
                'total_invoices' => Invoice::whereBetween('created_at', $dateFilter)->count(),
                'pending_amount' => Invoice::whereIn('status', ['pending', 'overdue'])
                    ->whereBetween('created_at', $dateFilter)
                    ->sum('total'),
                'collection_rate' => $this->calculateCollectionRate($dateFilter),
            ];

            $top_clients = Client::select('clients.*')
                ->join('invoices', 'clients.id', '=', 'invoices.client_id')
                ->whereBetween('invoices.created_at', $dateFilter)
                ->groupBy('clients.id', 'clients.name', 'clients.email', 'clients.phone', 'clients.address', 'clients.status', 'clients.created_at', 'clients.updated_at')
                ->selectRaw('COUNT(invoices.id) as invoices_count, SUM(invoices.total) as total_amount')
                ->orderByDesc('total_amount')
                ->take(5)
                ->get();

            $monthly_revenue = Invoice::selectRaw('
                MONTH(created_at) as month,
                YEAR(created_at) as year,
                SUM(CASE WHEN status = "paid" THEN total ELSE 0 END) as revenue
            ')
                ->whereYear('created_at', now()->year)
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month')
                ->get();

            return response()->json([
                'stats' => $stats,
                'top_clients' => $top_clients,
                'monthly_revenue' => $monthly_revenue,
                'period' => $period,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error loading accountant dashboard'], 500);
        }
    }

    /**
     * Calculate collection rate for the given period
     */
    private function calculateCollectionRate($dateFilter)
    {
        $totalInvoiced = Invoice::whereBetween('created_at', $dateFilter)->sum('total');
        $totalCollected = Invoice::where('status', 'paid')
            ->whereBetween('created_at', $dateFilter)
            ->sum('total');

        if ($totalInvoiced == 0) {
            return 0;
        }

        return round(($totalCollected / $totalInvoiced) * 100, 2);
    }
}

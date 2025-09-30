<?php

namespace App\Services;

use App\Models\User;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminService
{
    // Obtiene estadísticas del dashboard para el administrador
    public function getDashboardStats(): array
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $currentYear = Carbon::now()->startOfYear();

        return [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'pending_role_requests' => User::whereNotNull('role_request')
                ->where('role_approved', false)
                ->count(),
            'monthly_invoices' => Invoice::where('created_at', '>=', $currentMonth)->count(),
            'yearly_invoices' => Invoice::where('created_at', '>=', $currentYear)->count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('total_amount'),
            'monthly_revenue' => Invoice::where('status', 'paid')
                ->where('created_at', '>=', $currentMonth)
                ->sum('total_amount'),
            'pending_invoices' => Invoice::where('status', 'pending')->count(),
            'overdue_invoices' => Invoice::where('status', 'overdue')->count(),
        ];
    }

    // Obtiene usuarios con solicitudes de rol
    public function getUsersWithRoleRequests()
    {
        return User::whereNotNull('role_request')
            ->where('role_approved', false)
            ->select('id', 'name', 'email', 'role', 'role_request', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // Aprueba la solicitud de rol
    public function approveRoleRequest(int $userId): bool
    {
        $user = User::findOrFail($userId);

        if (!$user->role_request) {
            return false;
        }

        $user->update([
            'role' => $user->role_request,
            'role_approved' => true,
            'role_approved_at' => now(),
            'role_request' => null
        ]);

        return true;
    }

    // Rechaza la solicitud de rol
    public function rejectRoleRequest(int $userId, string $reason = null): bool
    {
        $user = User::findOrFail($userId);

        if (!$user->role_request) {
            return false;
        }

        $user->update([
            'role_request' => null,
            'role_approved' => false,
            'rejection_reason' => $reason
        ]);

        return true;
    }

    // Obtiene datos de ingresos mensuales para gráficos
    public function getMonthlyRevenueData(): array
    {
        $monthlyData = Invoice::where('status', 'paid')
            ->where('created_at', '>=', Carbon::now()->subYear())
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as revenue'),
                DB::raw('COUNT(*) as invoices_count')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return $monthlyData->map(function ($item) {
            return [
                'month' => Carbon::createFromDate($item->year, $item->month, 1)->format('M Y'),
                'revenue' => (float) $item->revenue,
                'invoices_count' => $item->invoices_count
            ];
        })->toArray();
    }

    // Obtiene estadísticas de registro de usuarios
    public function getUserRegistrationStats(): array
    {
        $monthlyRegistrations = User::where('created_at', '>=', Carbon::now()->subYear())
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return $monthlyRegistrations->map(function ($item) {
            return [
                'month' => Carbon::createFromDate($item->year, $item->month, 1)->format('M Y'),
                'registrations' => $item->count
            ];
        })->toArray();
    }

    // Obtiene la configuración del sistema
    public function getSystemConfig(): array
    {
        return [
            'app_name' => config('app.name'),
            'app_version' => '1.0.0',
            'timezone' => config('app.timezone'),
            'maintenance_mode' => false,
            'registration_enabled' => true,
            'email_notifications' => true,
        ];
    }

    // Actualiza la configuración del sistema
    public function updateSystemConfig(array $config): bool
    {
    // Aquí se implementaría la lógica para actualizar la configuración del sistema
    // Por ahora, solo retorna true; normalmente implicaría actualizar variables de entorno o la base de datos
        return true;
    }
}

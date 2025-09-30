
<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\RoleDashboardController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });

    // Dashboard routes
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/recent-activity', [DashboardController::class, 'recentActivity']);

    // Client routes
    Route::apiResource('clients', ClientController::class);
    Route::post('/clients/{client}/toggle-status', [ClientController::class, 'toggleStatus']);
    Route::get('/clients/{client}/invoices', [ClientController::class, 'invoices']);
    Route::get('/clients/{client}/statistics', [ClientController::class, 'statistics']);
    Route::get('/clients-active', [ClientController::class, 'active']);

    // Invoice routes
    Route::apiResource('invoices', InvoiceController::class)->except(['destroy']);
    Route::middleware(['user.role:admin'])->delete('invoices/{invoice}', [InvoiceController::class, 'destroy']);
    Route::get('/invoices/{invoice}/edit-permissions', [InvoiceController::class, 'getEditPermissions']);
    Route::post('/invoices/{invoice}/change-status', [InvoiceController::class, 'changeStatus']);
    Route::post('/invoices/{invoice}/mark-as-paid', [InvoiceController::class, 'markAsPaid']);
    Route::post('/invoices/{invoice}/mark-as-sent', [InvoiceController::class, 'markAsSent']);
    Route::post('/invoices/{invoice}/cancel', [InvoiceController::class, 'cancel']);
    Route::get('/invoices-statistics', [InvoiceController::class, 'statistics']);

    // PDF routes
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf']);
    Route::get('/invoices/{invoice}/pdf-preview', [InvoiceController::class, 'previewPdf']);


    // ===== RUTAS POR ROLES =====

    // ADMIN - Control total del sistema
    Route::middleware(['user.role:admin'])->prefix('admin')->group(function () {
        // Dashboard y estadísticas
        Route::get('/dashboard', [RoleDashboardController::class, 'adminDashboard']);
        Route::get('/dashboard/stats', [AdminController::class, 'getDashboardStats']);
        Route::get('/dashboard/revenue-data', [AdminController::class, 'getRevenueData']);
        Route::get('/dashboard/user-stats', [AdminController::class, 'getUserStats']);

        // Gestión de usuarios
        Route::get('/users', [AdminController::class, 'getUsers']);
        Route::put('/users/{user}', [AdminController::class, 'updateUser']);
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser']);
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus']);
        Route::post('/users/{user}/change-password', [UserController::class, 'changePassword']);
        Route::get('/users/{user}/statistics', [UserController::class, 'statistics']);

        // Gestión de solicitudes de roles
        Route::get('/role-requests', [AdminController::class, 'getRoleRequests']);
        Route::post('/role-requests/{user}/approve', [AdminController::class, 'approveRoleRequest']);
        Route::post('/role-requests/{user}/reject', [AdminController::class, 'rejectRoleRequest']);

        // Configuración del sistema
        Route::get('/system-config', [AdminController::class, 'getSystemConfig']);
        Route::put('/system-config', [AdminController::class, 'updateSystemConfig']);

        // Estadísticas generales del sistema
        Route::get('/system-stats', [DashboardController::class, 'systemStats']);
    });

    // EMPLOYEE - Crear y gestionar facturas
    Route::middleware(['user.role:employee,admin'])->prefix('employee')->group(function () {
        Route::get('/dashboard', [RoleDashboardController::class, 'employeeDashboard']);
        Route::get('/my-invoices', [InvoiceController::class, 'myInvoices']);
        Route::post('/invoices', [InvoiceController::class, 'store']);
        Route::put('/invoices/{invoice}', [InvoiceController::class, 'update']);
    });

    // CUSTOMER - Ver sus facturas
    Route::middleware(['user.role:customer,admin'])->prefix('customer')->group(function () {
        Route::get('/dashboard', [RoleDashboardController::class, 'customerDashboard']);
        Route::get('/my-invoices', [InvoiceController::class, 'customerInvoices']);
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show']);
        Route::post('/invoices/{invoice}/mark-as-received', [InvoiceController::class, 'markAsReceived']);
    });

    // ACCOUNTANT - Reportes y estadísticas
    Route::middleware(['user.role:accountant,admin'])->prefix('accountant')->group(function () {
        Route::get('/dashboard', [RoleDashboardController::class, 'accountantDashboard']);
        Route::get('/reports/monthly', [InvoiceController::class, 'monthlyReport']);
        Route::get('/reports/yearly', [InvoiceController::class, 'yearlyReport']);
        Route::get('/reports/clients', [ClientController::class, 'clientsReport']);
    });

    // USER - Funcionalidades básicas
    Route::middleware(['user.role:user,customer,employee,accountant,admin'])->prefix('user')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
        Route::post('/request-role-change', [AuthController::class, 'requestRoleChange']);
    });
});

// Rutas para reportes PDF solo para administradores
Route::middleware(['auth:sanctum', 'user.role:admin'])->prefix('admin')->group(function () {
    Route::get('/reportes/usuarios-completos/pdf', [ReportController::class, 'usuariosCompletosPdf']);
    Route::get('/reportes/usuarios-activos/pdf', [ReportController::class, 'usuariosActivosPdf']);
    Route::get('/reportes/facturas-mes/pdf', [ReportController::class, 'facturasMesPdf']);
    Route::get('/reportes/todas-facturas/pdf', [ReportController::class, 'todasFacturasPdf']);
    Route::get('/reportes/ingresos-mensuales/pdf', [ReportController::class, 'ingresosMensualesPdf']);
    Route::get('/reportes/reporte-anual/pdf', [ReportController::class, 'reporteAnualPdf']);
});

// Rutas para gestión de solicitudes de usuarios
Route::middleware(['auth:sanctum', 'user.role:admin'])->prefix('admin')->group(function () {
    Route::get('/user-requests', [AdminController::class, 'getPendingUsers']);
    Route::post('/user-requests/{user}/approve', [AdminController::class, 'approveUser']);
    Route::post('/user-requests/{user}/reject', [AdminController::class, 'rejectUser']);
});

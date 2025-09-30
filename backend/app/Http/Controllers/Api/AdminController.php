<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AdminService;
use App\Services\UserService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    // ...existing code...
    /**
     * Get pending user requests (users not active)
     */
    public function getPendingUsers(): JsonResponse
    {
        try {
            $users = User::where('is_active', false)->get();
            return response()->json($users);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener usuarios pendientes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve a user (activate)
     */
    public function approveUser($userId): JsonResponse
    {
        try {
            $user = User::findOrFail($userId);
            $user->is_active = true;
            $user->save();
            return response()->json(['message' => 'Usuario aprobado', 'user' => $user]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al aprobar usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject a user (delete)
     */
    public function rejectUser($userId): JsonResponse
    {
        try {
            $user = User::findOrFail($userId);
            $user->delete();
            return response()->json(['message' => 'Usuario rechazado']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al rechazar usuario',
                'error' => $e->getMessage()
            ], 500);
    }
}

protected AdminService $adminService;
protected UserService $userService;

    public function __construct(AdminService $adminService, UserService $userService)
    {
    $this->adminService = $adminService;
    $this->userService = $userService;
    }

    /**
     * Get dashboard statistics
     */
    public function getDashboardStats(): JsonResponse
    {
        try {
            $stats = $this->adminService->getDashboardStats();

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en getDashboardStats', [
                'exception' => $e,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all users with pagination and filtering
     */
    public function getUsers(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['search', 'role', 'status']);
            $perPage = $request->get('per_page', 15);

            $users = $this->userService->getAll($filters, $perPage);

            return response()->json([
                'success' => true,
                'data' => $users
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener usuarios',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user role and status
     */
    public function updateUser(Request $request, int $userId): JsonResponse
    {
        try {
            $user = User::findOrFail($userId);

            $validated = $request->validate([
                'role' => 'sometimes|in:user,customer,employee,accountant,admin',
                'is_active' => 'sometimes|boolean',
            ]);

            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Usuario actualizado exitosamente',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get users with pending role requests
     */
    public function getRoleRequests(): JsonResponse
    {
        try {
            $requests = $this->adminService->getUsersWithRoleRequests();

            return response()->json([
                'success' => true,
                'data' => $requests
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener solicitudes de roles',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve role request
     */
    public function approveRoleRequest(int $userId): JsonResponse
    {
        try {
            $success = $this->adminService->approveRoleRequest($userId);

            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró solicitud de rol pendiente'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Solicitud de rol aprobada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al aprobar solicitud de rol',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject role request
     */
    public function rejectRoleRequest(Request $request, int $userId): JsonResponse
    {
        try {
            $reason = $request->get('reason');
            $success = $this->adminService->rejectRoleRequest($userId, $reason);

            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró solicitud de rol pendiente'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Solicitud de rol rechazada'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al rechazar solicitud de rol',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get monthly revenue data for charts
     */
    public function getRevenueData(): JsonResponse
    {
        try {
            $data = $this->adminService->getMonthlyRevenueData();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos de ingresos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user registration statistics
     */
    public function getUserStats(): JsonResponse
    {
        try {
            $data = $this->adminService->getUserRegistrationStats();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas de usuarios',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get system configuration
     */
    public function getSystemConfig(): JsonResponse
    {
        try {
            $config = $this->adminService->getSystemConfig();

            return response()->json([
                'success' => true,
                'data' => $config
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener configuración del sistema',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update system configuration
     */
    public function updateSystemConfig(Request $request): JsonResponse
    {
        try {
            $config = $request->validate([
                'maintenance_mode' => 'boolean',
                'registration_enabled' => 'boolean',
                'email_notifications' => 'boolean',
            ]);

            $success = $this->adminService->updateSystemConfig($config);

            return response()->json([
                'success' => $success,
                'message' => $success ? 'Configuración actualizada exitosamente' : 'Error al actualizar configuración'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar configuración del sistema',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete user
     */
    public function deleteUser(int $userId): JsonResponse
    {
        try {
            $user = User::findOrFail($userId);

            // Prevent deleting yourself
            if ($user->id === auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No puedes eliminar tu propia cuenta'
                ], 422);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Usuario eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

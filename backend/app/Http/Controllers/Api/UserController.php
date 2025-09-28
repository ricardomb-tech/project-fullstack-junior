<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
        // Only admin users can access user management
        $this->middleware('admin');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['search', 'role', 'is_active']);
            $perPage = $request->get('per_page', 15);

            $users = $this->userService->getAll($filters, $perPage);

            return response()->json([
                'message' => 'Usuarios obtenidos exitosamente',
                'data' => $users
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener los usuarios',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request): JsonResponse
    {
        try {
            $user = $this->userService->create($request->validated());

            return response()->json([
                'message' => 'Usuario creado exitosamente',
                'data' => $user
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear el usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): JsonResponse
    {
        try {
            $userWithInvoices = $this->userService->getWithInvoices($user->id);

            return response()->json([
                'message' => 'Usuario obtenido exitosamente',
                'data' => $userWithInvoices
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener el usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user): JsonResponse
    {
        try {
            $updatedUser = $this->userService->update($user, $request->validated());

            return response()->json([
                'message' => 'Usuario actualizado exitosamente',
                'data' => $updatedUser
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar el usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): JsonResponse
    {
        try {
            if ($user->id === auth()->id()) {
                return response()->json([
                    'message' => 'No puedes eliminar tu propia cuenta'
                ], 400);
            }

            if ($user->invoices()->exists()) {
                return response()->json([
                    'message' => 'No se puede eliminar un usuario con facturas existentes'
                ], 400);
            }

            $this->userService->delete($user);

            return response()->json([
                'message' => 'Usuario eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar el usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle user active status.
     */
    public function toggleStatus(User $user): JsonResponse
    {
        try {
            if ($user->id === auth()->id()) {
                return response()->json([
                    'message' => 'No puedes cambiar tu propio estado'
                ], 400);
            }

            $updatedUser = $this->userService->toggleStatus($user);

            return response()->json([
                'message' => 'Estado del usuario actualizado exitosamente',
                'data' => $updatedUser
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al cambiar el estado del usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change user password.
     */
    public function changePassword(Request $request, User $user): JsonResponse
    {
        try {
            $request->validate([
                'password' => 'required|string|min:6|confirmed'
            ]);

            $updatedUser = $this->userService->changePassword($user, $request->password);

            return response()->json([
                'message' => 'Contraseña cambiada exitosamente',
                'data' => $updatedUser
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Datos de validación incorrectos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al cambiar la contraseña',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user statistics.
     */
    public function statistics(User $user): JsonResponse
    {
        try {
            $statistics = $this->userService->getUserStatistics($user);

            return response()->json([
                'message' => 'Estadísticas del usuario obtenidas exitosamente',
                'data' => $statistics
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las estadísticas del usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

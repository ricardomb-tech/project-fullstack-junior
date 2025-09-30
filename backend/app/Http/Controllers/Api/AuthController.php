<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\UserService;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Register a new user.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $userData = $request->validated();
            // El usuario se crea como inactivo
            $userData['is_active'] = false;
            $user = $this->userService->create($userData);

            return response()->json([
                'message' => 'Usuario registrado exitosamente. Debe esperar la aprobación del administrador.',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'is_active' => $user->is_active,
                    ]
                ]
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al registrar usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Login user.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $credentials = $request->only('email', 'password');

            \Log::info('Intento de login', ['email' => $credentials['email']]);

            if (!Auth::attempt($credentials)) {
                \Log::warning('Login fallido: credenciales incorrectas', ['email' => $credentials['email']]);
                return response()->json([
                    'message' => 'Credenciales inválidas',
                    'errors' => ['email' => ['Las credenciales proporcionadas son incorrectas.']]
                ], 401);
            }

            $user = Auth::user();

            if (!$user->is_active) {
                \Log::warning('Login fallido: cuenta inactiva', ['email' => $user->email, 'id' => $user->id]);
                Auth::logout();
                return response()->json([
                    'message' => 'Cuenta inactiva',
                    'errors' => ['account' => ['Su cuenta se encuentra inactiva. Contacte al administrador.']]
                ], 403);
            }

            // Revoke existing tokens if needed
            $user->tokens()->delete();

            $token = $user->createToken('auth_token', ['*'], now()->addDays(30))->plainTextToken;

            \Log::info('Login exitoso', ['email' => $user->email, 'id' => $user->id]);

            return response()->json([
                'message' => 'Inicio de sesión exitoso',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'is_active' => $user->is_active,
                        'roles' => $user->getRoleNames(),
                        'permissions' => $user->getAllPermissions()->pluck('name'),
                        'display_role' => $user->getDisplayRole(),
                    ],
                    'token' => $token,
                    'expires_at' => now()->addDays(30)->toISOString(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error en el inicio de sesión',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout user.
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Sesión cerrada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al cerrar sesión',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get authenticated user.
     */
    public function user(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            return response()->json([
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_active' => $user->is_active,
                    'email_verified_at' => $user->email_verified_at,
                    'created_at' => $user->created_at,
                    'roles' => $user->getRoleNames(),
                    'permissions' => $user->getAllPermissions()->pluck('name'),
                    'display_role' => $user->getDisplayRole(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Refresh token.
     */
    public function refresh(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $user->currentAccessToken()->delete();
            $token = $user->createToken('auth_token', ['*'], now()->addDays(30))->plainTextToken;

            return response()->json([
                'message' => 'Token renovado exitosamente',
                'data' => [
                    'token' => $token,
                    'expires_at' => now()->addDays(30)->toISOString(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al renovar token',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

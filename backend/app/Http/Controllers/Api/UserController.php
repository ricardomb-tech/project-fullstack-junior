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
        $this->middleware(function ($request, $next) {
            if (!$request->user()->isAdmin()) {
                return response()->json(['message' => 'Access denied'], 403);
            }
            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'role', 'is_active']);
        $perPage = $request->get('per_page', 15);

        $users = $this->userService->getAll($filters, $perPage);

        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->validated());

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): JsonResponse
    {
        $userWithInvoices = $this->userService->getWithInvoices($user->id);

        return response()->json($userWithInvoices);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user): JsonResponse
    {
        $updatedUser = $this->userService->update($user, $request->validated());

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $updatedUser
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): JsonResponse
    {
        if ($user->id === auth()->id()) {
            return response()->json([
                'message' => 'Cannot delete your own account'
            ], 400);
        }

        if ($user->invoices()->exists()) {
            return response()->json([
                'message' => 'Cannot delete user with existing invoices'
            ], 400);
        }

        $this->userService->delete($user);

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }

    /**
     * Toggle user active status.
     */
    public function toggleStatus(User $user): JsonResponse
    {
        if ($user->id === auth()->id()) {
            return response()->json([
                'message' => 'Cannot change your own status'
            ], 400);
        }

        $updatedUser = $this->userService->toggleStatus($user);

        return response()->json([
            'message' => 'User status updated successfully',
            'user' => $updatedUser
        ]);
    }

    /**
     * Change user password.
     */
    public function changePassword(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed'
        ]);

        $updatedUser = $this->userService->changePassword($user, $request->password);

        return response()->json([
            'message' => 'Password changed successfully',
            'user' => $updatedUser
        ]);
    }

    /**
     * Get user statistics.
     */
    public function statistics(User $user): JsonResponse
    {
        $statistics = $this->userService->getUserStatistics($user);

        return response()->json($statistics);
    }
}

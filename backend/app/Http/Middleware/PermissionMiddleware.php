<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!$request->user()) {
            return response()->json([
                'message' => 'No autenticado.'
            ], 401);
        }

        if (!$request->user()->can($permission)) {
            return response()->json([
                'message' => 'Acceso denegado. No tienes permisos para realizar esta acción.',
                'required_permission' => $permission,
                'user_permissions' => $request->user()->getAllPermissions()->pluck('name'),
            ], 403);
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return response()->json([
                'message' => 'No autenticado.'
            ], 401);
        }

        // Check if user has admin permissions using multiple methods
        if (!$request->user()->hasAdminPermissions()) {
            return response()->json([
                'message' => 'Acceso denegado. Se requieren permisos de administrador.',
                'user_role' => $request->user()->role,
                'user_roles' => $request->user()->getRoleNames(),
            ], 403);
        }

        return $next($request);
    }
}

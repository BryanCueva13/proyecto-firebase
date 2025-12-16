<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado'
            ], 401);
        }

        // Decodificar token
        $decoded = base64_decode($token);
        $parts = explode(':', $decoded);
        $userId = $parts[0] ?? null;

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Token inválido'
            ], 401);
        }

        // Obtener usuario de Firebase
        $firebase = app(\App\Services\FirebaseService::class);
        $user = $firebase->getUser($userId);

        if (!$user || $user['role'] !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado. Se requieren permisos de administrador'
            ], 403);
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Maneja la solicitud entrante.
     *
     * @param array<int, string> $roles Los roles permitidos para esta ruta
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Verificar autenticación
        $user = $request->user();
        
        if (!$user) {
            // Retorna 401 (No Autorizado / Unauthenticated)
            return response()->json(['error' => 'No autenticado'], 401);
        }

        // 2. Verificar roles
        // Se llama al método hasAnyRole() que definimos en el modelo User
        if (!$user->hasAnyRole($roles)) {
            // Retorna 403 (Prohibido / Forbidden)
            return response()->json([
                'error' => 'No autorizado para esta acción',
                'rol_requerido' => $roles,
                'tu_rol' => $user->roles->pluck('name') // Asume que la relación 'roles' existe
            ], 403);
        }

        return $next($request);
    }
}

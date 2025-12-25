<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Closure;


class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
     protected function redirectTo($request): ?string
    {
        // PARA API: Nunca redirigir, siempre devolver JSON
        if ($request->expectsJson() || $request->is('api/*')) {
            return null;
        }

        // Solo redirigir para aplicaciones web
        return route('login');
    }

    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next, ...$guards)
    {
        try {
            $this->authenticate($request, $guards);
        } catch (\Illuminate\Auth\AuthenticationException $e) {
            // Para API, siempre devolver JSON
            return response()->json([
                'error' => 'No autenticado',
                'message' => 'Token de acceso inválido o expirado'
            ], 401);
        }

        return $next($request);
    }
    
}

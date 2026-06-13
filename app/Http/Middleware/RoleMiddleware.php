<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // ✅ 1. Verificar si está logueado
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // ✅ 2. Verificar rol
        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'No autorizado');
        }

        return $next($request);
    }
}

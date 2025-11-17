<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, $roles)
    {
        if (! $request->user()) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        $allowed = explode('|', $roles);
        if (! in_array($request->user()->perfil, $allowed)) {
            return response()->json(['message' => 'Acceso denegado. Perfil no autorizado.'], 403);
        }

        return $next($request);
    }
}

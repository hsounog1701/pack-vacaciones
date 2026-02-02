<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdvancedRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !in_array(auth()->user()->rol, ['admin', 'advanced'])) {
            abort(403, 'No tienes permisos para gestionar paquetes.');
        }

        return $next($request);
    }
}
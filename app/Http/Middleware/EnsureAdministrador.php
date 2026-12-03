<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restringe una ruta al administrador. Se usa junto a "auth": ->middleware('administrador').
 */
class EnsureAdministrador
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isAdministrador(), 403);

        return $next($request);
    }
}

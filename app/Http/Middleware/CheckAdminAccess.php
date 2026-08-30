<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->query('role') !== 'admin') {
            return response(
                '<h1>Accès refusé</h1><p>Ajoutez <code>?role=admin</code> à l’URL pour accéder à l’administration.</p>',
                403
            );
        }

        return $next($request);
    }
}
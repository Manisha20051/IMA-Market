<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('super_admin') ?? $request->user();

        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Platform admin access only.');
        }

        return $next($request);
    }
}

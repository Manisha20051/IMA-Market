<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventSuperAdminFromSellerPanel
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isSuperAdmin()) {
            return redirect()->route('super-admin.dashboard')
                ->with('info', 'Platform admins manage the marketplace, not individual stalls.');
        }

        return $next($request);
    }
}

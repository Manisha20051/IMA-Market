<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user('seller') ?? $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! in_array($user->role, $roles, true)) {
            if ($user->isSuperAdmin() && in_array('seller', $roles, true)) {
                return redirect()->route('super-admin.dashboard')
                    ->with('error', 'Platform admins cannot access the seller panel.');
            }

            if (in_array('seller', $roles, true)) {
                $ownedStall = $user->ownedStall;
                if ($ownedStall?->status === 'pending' || $ownedStall?->status === 'rejected') {
                    return redirect()->route('seller.pending');
                }

                return redirect()->route('seller.apply')
                    ->with('info', 'Complete stall verification to access the seller panel.');
            }

            abort(403, 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}

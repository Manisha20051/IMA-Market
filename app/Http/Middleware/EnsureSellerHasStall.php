<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerHasStall
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('seller') ?? $request->user();

        if ($user?->isSuperAdmin()) {
            return redirect()->route('super-admin.dashboard');
        }

        if (! $user || $user->role !== 'seller' || ! $user->stall_id) {
            return redirect()->route('seller.apply')
                ->with('error', 'Complete stall setup to access the seller dashboard.');
        }

        $stall = $user->stall;
        if (! $stall || ! $stall->isApproved()) {
            return redirect()->route('seller.pending')
                ->with('info', 'Your stall is awaiting approval from IMA MARKET admin.');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Stall;
use App\Models\SecurityLog;
use App\Models\User;
use App\Support\SuperAdminGate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PortalSessionController extends Controller
{
    public function createSeller()
    {
        return view('auth.seller-login');
    }

    /**
     * Merchant portal: sellers and applicants only (not customers-only shopping login, not platform admin).
     */
    public function storeSeller(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Removed hardcoded email check for seller login

        if (! Auth::guard('seller')->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            SecurityLog::record('seller_login_failed', $request, null, ['email' => $request->input('email')]);
            throw ValidationException::withMessages([
                'email' => 'Invalid credentials.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::guard('seller')->user();

        if ($user->isSuperAdmin()) {
            SecurityLog::record('seller_login_blocked', $request, $user);
            Auth::guard('seller')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Platform administrators must sign in at Super Admin login.',
            ]);
        }

        SecurityLog::record('seller_login_succeeded', $request, $user);

        if ($user->isSeller() && $user->stall?->isApproved()) {
            return redirect()->route('seller.dashboard');
        }

        $ownedStall = $user->ownedStall;
        if ($ownedStall && in_array($ownedStall->status, [Stall::STATUS_PENDING, Stall::STATUS_REJECTED], true)) {
            return redirect()->route('seller.pending');
        }

        return redirect()
            ->route('seller.apply')
            ->with('info', 'Complete your stall application to become a seller.');
    }

    public function destroySeller(Request $request)
    {
        Auth::guard('seller')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function createSuperAdmin()
    {
        return view('auth.super-admin-login');
    }

    /**
     * Platform portal: only the single designated super admin account.
     */
    public function storeSuperAdmin(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Removed hardcoded email check for super admin login

        if (! Auth::guard('super_admin')->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            SecurityLog::record('super_admin_login_failed', $request, null, ['email' => $request->input('email')]);
            throw ValidationException::withMessages([
                'email' => 'Invalid credentials.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::guard('super_admin')->user();

        if (! $user->isSuperAdmin()) {
            SecurityLog::record('super_admin_login_blocked', $request, $user);
            Auth::guard('super_admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'This account is not activated as platform administrator.',
            ]);
        }

        SecurityLog::record('super_admin_login_succeeded', $request, $user);

        return redirect()->route('super-admin.dashboard');
    }

    public function destroySuperAdmin(Request $request)
    {
        Auth::guard('super_admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

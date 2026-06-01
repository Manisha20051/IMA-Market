<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Stall;
use App\Models\SecurityLog;
use App\Support\SuperAdminGate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create(Request $request)
    {
        return view('auth.login', [
            'sellerIntent' => $request->query('intent') === 'seller',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (SuperAdminGate::isReservedEmail($request->email)) {
            return back()->withErrors(['email' => 'Use the Super Admin login page for this account.'])->onlyInput('email');
        }

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->query('intent') === 'seller' || $request->input('intent') === 'seller') {
            return redirect()->route('seller.apply');
        }

        return redirect()->route('home');
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

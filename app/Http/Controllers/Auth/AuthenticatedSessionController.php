<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();

        if (!$user->is_system_active) {
            Auth::logout();

            return redirect()->route('login')->withErrors([
                'email' => 'Your account is inactive. Please contact your system administrator.',
            ]);
        }

        $activeRoles = $user->activeRoles()->with('role')->get();
        $roleNames = $activeRoles->pluck('role.name')->toArray();
        $roleCount = count($roleNames);

        $isSystemStaff = $activeRoles->contains(function ($assignedRole) {
            return in_array($assignedRole->role->name, ['Super Admin', 'Sub Admin']);
        });

        if (!$isSystemStaff && is_null($user->hotel_id)) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Access Denied: Your account is not associated with any hotel. Please contact system support.',
            ]);
        }

        if (Hash::check(env('DEFAULT_USER_PASSWORD'), $user->password)) {
            return redirect()->route('password.change');
        }

        $request->session()->regenerate();

        if ($roleCount >= 1 && $roleCount <= 2) {
            $frontDeskRoles = ['Receptionist', 'Cashier'];
            if (empty(array_diff($roleNames, $frontDeskRoles))) {
                return redirect()->intended(route('front-desk.dashboard', absolute: false));
            }

            $systemRoles = ['Super Admin', 'Sub Admin'];
            if (empty(array_diff($roleNames, $systemRoles))) {
                return redirect()->intended(route('system.dashboard', absolute: false));
            }
        }

        if ($roleCount === 1) {
            $singleRole = $roleNames[0];

            return match ($singleRole) {
                'Admin'   => redirect()->intended(route('administration.dashboard', absolute: false)),
                'Manager' => redirect()->intended(route('management.dashboard', absolute: false)),
                'CEO'     => redirect()->intended(route('ceo.dashboard', absolute: false)),
                default   => redirect()->intended(route('dashboard', absolute: false)),
            };
        }

        if ($roleCount > 1) {
            return redirect()->intended(route('role.selection', absolute: false));
        }

        Auth::logout();
        return redirect()->route('login')->withErrors([
            'email' => 'You have no active role in the system. Please contact your system administrator.',
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

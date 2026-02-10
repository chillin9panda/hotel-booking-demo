<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function roleSelection()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $activeRoles = $user->activeRoles()
            ->with(['role', 'hotel'])
            ->get();

        if ($activeRoles->isEmpty()) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'No active roles assigned.']);
        }

        return view('auth.role-selection', compact('activeRoles'));
    }

    public function system()
    {
        return view('dashboards.system');
    }

    public function management()
    {
        return view('dashboards.management');
    }

    public function frontDesk()
    {
        return view('dashboards.front-desk');
    }

    public function admin()
    {
        return view('dashboards.admin');
    }

    public function ceo()
    {
        return view('dashboards.ceo');
    }

    public function showChangePassword()
    {
        return view('auth.force-change-password');
    }
}

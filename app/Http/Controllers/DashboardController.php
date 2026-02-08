<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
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

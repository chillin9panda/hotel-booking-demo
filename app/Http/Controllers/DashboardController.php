<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingPayment;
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
        $hotelId = Auth::user()->hotel_id;
        $today = now()->format('Y-m-d');
        $startOfWeek = now()->startOfWeek()->format('Y-m-d');
        $endOfWeek = now()->endOfWeek()->format('Y-m-d');

        $todayCheckIns = Booking::where('hotel_id', $hotelId)
            ->where('check_in_date', $today)->count();

        $todayCheckOuts = Booking::where('hotel_id', $hotelId)
            ->where('check_out_date', $today)->count();

        $todayReservations = Booking::where('hotel_id', $hotelId)
            ->whereDate('created_at', $today)->count();

        $activeBookings = Booking::where('hotel_id', $hotelId)
            ->where('status', 'Checked-In')->count();

        $checkedOutCount = Booking::where('hotel_id', $hotelId)
            ->where('status', 'Checked-Out')->count();

        $cancelledCount = Booking::where('hotel_id', $hotelId)
            ->where('status', 'Cancelled')->count();

        $totalBookings = Booking::where('hotel_id', $hotelId)->count();

        $todayIncome = BookingPayment::where('hotel_id', $hotelId)
            ->whereDate('created_at', $today)->sum('amount');

        $totalPaid = BookingPayment::where('hotel_id', $hotelId)->sum('amount');

        $totalReceivable = \App\Models\BookingBilling::where('hotel_id', $hotelId)->sum('total_amount');
        $totalDue = $totalReceivable - $totalPaid;

        $pendingDeposits = Booking::where('hotel_id', $hotelId)
            ->where('status', 'Reserved')
            ->whereHas('bookingBilling', function ($query) {
                $query->where('paid_amount', 0);
            })->count();

        $tomorrowArrivals = Booking::where('hotel_id', $hotelId)
            ->where('check_in_date', now()->addDay()->format('Y-m-d'))->count();

        $weeklyArrivals = Booking::where('hotel_id', $hotelId)
            ->whereBetween('check_in_date', [$today, $endOfWeek])->count();

        $totalReserved = Booking::where('hotel_id', $hotelId)
            ->where('status', 'Reserved')->count();

        return view('dashboards.front-desk', compact(
            'todayCheckIns',
            'todayCheckOuts',
            'todayReservations',
            'activeBookings',
            'checkedOutCount',
            'cancelledCount',
            'totalBookings',
            'todayIncome',
            'totalPaid',
            'totalReceivable',
            'totalDue',
            'pendingDeposits',
            'tomorrowArrivals',
            'weeklyArrivals',
            'totalReserved'
        ));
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

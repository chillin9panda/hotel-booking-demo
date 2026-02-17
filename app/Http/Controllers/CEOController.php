<?php

namespace App\Http\Controllers;

use App\Exports\CEOReportExport;
use App\Models\Booking;
use App\Models\BookingPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class CEOController extends Controller
{
    public function index()
    {
        $hotelId = Auth::user()->hotel_id;
        $startOfMonth = now()->startOfMonth();

        $stats = [
            'monthly_bookings' => Booking::where('hotel_id', $hotelId)->whereBetween('created_at', [$startOfMonth, now()])->count(),
            'active_bookings'  => Booking::where('hotel_id', $hotelId)->where('status', 'Checked-In')->count(),
            'monthly_income'    => BookingPayment::where('hotel_id', $hotelId)->whereBetween('created_at', [$startOfMonth, now()])->sum('amount'),
        ];

        return view('dashboards.ceo', compact('stats'));
    }

    public function exportReport(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date'   => 'required|date|after_or_equal:from_date',
        ]);

        $hotelId = Auth::user()->hotel_id;
        $filename = $request->from_date . '_to_' . $request->to_date . '.xlsx';

        return Excel::download(
            new CEOReportExport($request->from_date, $request->to_date, $hotelId),
            $filename
        );
    }
}

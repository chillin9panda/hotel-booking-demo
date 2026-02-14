<?php

namespace App\Http\Controllers;

use App\Enums\BillingStatus;
use App\Models\BookingBilling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingBillingsController extends Controller
{
    public function index(Request $request)
    {
        $hotelId = Auth::user()->hotel_id;

        $query = BookingBilling::with(['bookingData.guest', 'bookingData.room'])
            ->where('hotel_id', $hotelId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('bookingData.guest', function ($g) use ($s) {
                    $g->where('first_name', 'like', "%$s%")
                        ->orWhere('last_name', 'like', "%$s%")
                        ->orWhere('email', 'like', "%$s%")
                        ->orWhere('phone_number', 'like', "%$s%");
                })
                    ->orWhereHas('bookingData.room', function ($r) use ($s) {
                        $r->where('name', 'like', "%$s%");
                    });
            });
        }

        $billings = $query->orderByRaw("CASE
                WHEN status = '" . BillingStatus::PENDING->value . "' THEN 1
                WHEN status = '" . BillingStatus::PAID->value . "' THEN 2
                WHEN status = '" . BillingStatus::CANCELLED->value . "' THEN 3
                ELSE 4 END")
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('front-desk.billings', compact('billings'));
    }

    public function show(Request $request)
    {
        $billing = BookingBilling::with(['bookingData.guest', 'bookingData.room', 'addedBy', 'bookingPayment'])
            ->where('hotel_id', Auth::user()->hotel_id)
            ->findOrFail($request->id);

        return view('front-desk.billing-details', compact('billing'));
    }
}

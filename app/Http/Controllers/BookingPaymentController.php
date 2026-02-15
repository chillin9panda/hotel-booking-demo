<?php

namespace App\Http\Controllers;

use App\Enums\BillingStatus;
use App\Models\BankAccount;
use App\Models\BookingBilling;
use App\Models\BookingPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingPaymentController extends Controller
{
    public function show(Request $request)
    {
        $hotelId = Auth::user()->hotel_id;

        $billing = BookingBilling::with(['bookingData.guest', 'bookingData.room', 'addedBy', 'bookingPayment'])
            ->where('hotel_id', $hotelId)
            ->findOrFail($request->id);

        $bankAccounts = BankAccount::where('hotel_id', $hotelId)
            ->where('is_deleted', false)
            ->get();

        return view('front-desk.billing-details', compact('billing', 'bankAccounts'));
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'billing_id' => 'required|exists:booking_billings,id',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required',
            'account_id' => 'required_if:method,Bank',
            'transaction_id' => 'required_if:method,Bank',
        ]);

        return DB::transaction(function () use ($request) {
            $billing = BookingBilling::lockForUpdate()->find($request->billing_id);

            if ($request->amount > $billing->pending_amount) {
                return back()->withErrors(['amount' => 'Payment exceeds pending balance.']);
            }

            // 1. Create the Payment Record
            BookingPayment::create([
                'billing' => $billing->id,
                'method' => $request->method,
                'amount' => $request->amount,
                'account' => $request->method === 'Bank' ? $request->account_id : null,
                'transaction_id' => $request->transaction_id,
                'is_complete' => true,
                'added_by' => Auth::id(),
                'hotel_id' => Auth::user()->hotel_id,
            ]);

            // 2. Update Billing Totals
            $billing->paid_amount += $request->amount;
            $billing->pending_amount -= $request->amount;

            if ($billing->pending_amount <= 0) {
                $billing->status = BillingStatus::PAID;
            }

            $billing->save();

            return back()->with('success', 'Payment processed successfully.');
        });
    }
}

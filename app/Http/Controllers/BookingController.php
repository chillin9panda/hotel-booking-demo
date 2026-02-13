<?php

namespace App\Http\Controllers;

use App\Enums\BillingStatus;
use App\Enums\BookingStatus;
use App\Enums\RoomStatus;
use App\Models\Booking;
use App\Models\BookingBilling;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function frontDeskIndex(Request $request)
    {
        $user = Auth::user();
        $hotelId = $user->hotel_id;

        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $query = Booking::where('hotel_id', $hotelId)
            ->with(['guest']);

        if ($request->filled('status_filter')) {
            $query->where('status', $request->status_filter);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('guest', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $bookings = $query->orderBy($sort, $direction)->paginate(15);

        return view('front-desk.bookings', compact('bookings'));
    }

    public function create()
    {
        $hotelId = Auth::user()->hotel_id;

        $guests = Guest::where('hotel_id', $hotelId)->get();
        $rooms = Room::where('hotel_id', $hotelId)
            ->where('status', 'available')
            ->get();

        return view('front-desk.booking-create', compact('guests', 'rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'status' => 'required|in:Reserved,Checked-In',
        ]);

        $validated['hotel_id'] = Auth::user()->hotel_id;
        $validated['created_by'] = Auth::id();

        $room = Room::FindOrFail($validated['room_id']);
        $fromStatus = $room->status_id;
        $toStatus = '';
        if ($validated['status'] === BookingStatus::RESERVED->value) {
            $toStatus = RoomStatus::RESERVED->value;
        }

        if ($validated['status'] === BookingStatus::CHECKED_IN->value) {
            $toStatus = RoomStatus::BOOKED->value;
        }


        try {
            DB::transaction(function () use ($validated) {

                $booking = Booking::create($validated);

                self::addBookingBilling($booking, "New Booking Creation!");
            });

            $room->update([
                'status' => $toStatus,
            ]);

            RoomStatusChangeLogController::store($room, $fromStatus, $toStatus, "New Booking Creation");

            return redirect()->route('front-desk.bookings')->with('success', 'Booking created!');
        } catch (\Exception $e) {
            Log::error("Booking Creation Failed" . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Something went wrong while trying to create a booking.');
        }
    }

    private static function addBookingBilling(Booking $booking, $reason)
    {
        $roomPrice = $booking->room->price;
        $daysStayed = abs($booking->check_in_date->diffInDays($booking->check_out_date));
        $daysStayed = $daysStayed < 1 ? 1 : $daysStayed;
        $totalAmount = $roomPrice * $daysStayed;

        BookingBilling::create([
            'reason' => $reason,
            'booking' => $booking->id,
            'total_amount' => $totalAmount,
            'pending_amount' => $totalAmount,
            'paid_amount' => 0,
            'status' => 'Pending',
            'added_by' => Auth::id(),
            'hotel_id' => $booking->hotel_id
        ]);
    }
}

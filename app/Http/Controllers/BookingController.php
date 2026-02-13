<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        Booking::create($validated);

        return redirect()->route('front-desk.bookings')->with('success', 'Booking created!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\RoomStatus;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $hotelId = $user->hotel_id;

        $query = Room::where('hotel_id', $hotelId)
            ->with(['roomType']);

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $rooms = $query->latest()->paginate(10);

        return view('management.rooms', compact('rooms'));
    }

    public function create()
    {
        $hotelId = Auth::user()->hotel_id;
        $roomTypes = RoomType::where('hotel_id', $hotelId)
            ->where('is_deleted', false)
            ->get();

        $statuses = RoomStatus::cases();

        return view('management.rooms-create', compact('roomTypes', 'statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'status'   => 'required|string',
            'price'    => 'required|numeric|min:0',
            'type_id'  => 'required|exists:room_types,id',
        ]);

        try {
            return DB::transaction(function () use ($validated) {

                $room = Room::create([
                    'name'        => $validated['name'],
                    'status'      => $validated['status'],
                    'price'       => $validated['price'],
                    'type_id'     => $validated['type_id'],
                    'hotel_id'    => Auth::user()->hotel_id,
                    'added_by_id' => Auth::id(),
                ]);

                RoomPriceChangeLogController::store($room, 0, $room->price, "Room creation");

                RoomStatusChangeLogController::store($room, null, $room->status, "Room creation");

                return redirect()->route(
                    'management.rooms'
                )->with('success', 'Room created successfully!');
            });
        } catch (\Exception $e) {
            Log::error("Failed to create room: " . $e->getMessage());

            return back()->withInput()->with('error', 'Something went wrong while saving the room.');
        }
    }

    public function show(Request $request)
    {

        $roomId = $request->query('id');

        $room = Room::with([
            'roomType',
            'creator',
            'priceChangeLogs' => fn($q) => $q->latest(),
            'statusChangeLogs' => fn($q) => $q->latest()
        ])
            ->where('hotel_id', Auth::user()->hotel_id)
            ->findOrFail($roomId);

        $statuses = RoomStatus::cases();

        return view('management.room-details', compact('room', 'statuses'));
    }
}

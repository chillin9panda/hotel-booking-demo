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

    public function updateStatus(Request $request, Room $room)
    {
        $request->validate([
            'status' => 'required|string',
            'reason' => 'required|string|max:255'
        ]);

        $oldRoomStatus = $room->status;

        try {
            DB::transaction(function () use ($room, $oldRoomStatus, $request) {
                $room->update([
                    'status' => $request->status
                ]);

                RoomStatusChangeLogController::store(
                    $room,
                    $oldRoomStatus,
                    $request->status,
                    $request->reason
                );
            });

            return back()->with('success', 'Room status updated and change logged.');
        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Error: Room update failed. History log could not be generated.'
            ]);
        }
    }

    public function updatePrice(Request $request, Room $room)
    {
        $request->validate([
            'price' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255'
        ]);

        $oldRoomPrice = $room->price;

        try {
            DB::transaction(function () use ($room, $oldRoomPrice, $request) {
                $room->update(['price' => $request->price]);

                RoomPriceChangeLogController::store(
                    $room,
                    $oldRoomPrice,
                    $request->price,
                    $request->reason
                );
            });

            return back()->with('success', 'New price set: ' . $request->price . ' ETB');
        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Error: Room price update failed. History log could not be generated.'
            ]);
        }
    }

    public function frontDeskIndex(Request $request)
    {
        $user = Auth::user();

        $query = Room::where('hotel_id', $user->hotel_id)
            ->with(['roomType']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rooms = $query->latest()->paginate(15);

        $statuses = RoomStatus::cases();

        return view('front-desk.rooms', compact('rooms', 'statuses'));
    }
}

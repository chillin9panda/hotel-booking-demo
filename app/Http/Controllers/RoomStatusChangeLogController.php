<?php

namespace App\Http\Controllers;

use App\Enums\RoomStatus;
use App\Models\Room;
use App\Models\RoomStatusChangeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomStatusChangeLogController extends Controller
{

    public static function store(Room $room, $fromStatus, $toStatus, $reason)
    {
        $user = Auth::user();

        RoomStatusChangeLog::create([
            'reason' => $reason,
            'from' => $fromStatus,
            'to' => $toStatus,
            'changed_by' => $user->id,
            'for_room' => $room->id,
            'hotel_id' => $user->hotel_id,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomPriceChangeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomPriceChangeLogController extends Controller
{

    public static function store(Room $room, $fromPrice, $toPrice, $reason)
    {
        $user = Auth::user();

        RoomPriceChangeLog::create([
            'reason' => $reason,
            'from' => $fromPrice,
            'to' => $toPrice,
            'changed_by' => $user->id,
            'for_room' => $room->id,
            'hotel_id' => $user->hotel_id,
        ]);
    }
}

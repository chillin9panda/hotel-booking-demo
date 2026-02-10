<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomTypeController extends Controller
{
    public function storeType(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:room_types,name,NULL,id,hotel_id,' . Auth::user()->hotel_id,
        ], [
            'name.unique' => 'This room type already exists for your hotel.'
        ]);

        RoomType::create([
            'name' => $validated['name'],
            'hotel_id' => Auth::user()->hotel_id,
            'is_deleted' => false
        ]);

        return redirect()->back()->with('success', 'Room type added!');
    }
}

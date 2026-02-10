<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::latest()->paginate(10);
        return view('system.hotels', compact('hotels'));
    }

    public function show(Request $request)
    {
        $id = $request->query('id');
        $hotel = Hotel::findOrFail($id);

        return view('system.hotel-details', compact('hotel'));
    }

    public function details($id)
    {
        $hotel = \App\Models\Hotel::findOrFail($id);
        return view('system.hotel-details', compact('hotel'));
    }

    public function create()
    {
        return view('system.hotels-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'required|string|max:10',
            'status' => 'required|string|in:Active,Trial,Suspended',
        ]);

        Hotel::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'address' => $validated['address'],
            'email' => $validated['email'] ?? null,
            'phone_number' => $validated['phone_number'],
            'status' => $validated['status'],
            'added_by' => Auth::id(),
        ]);

        return redirect()->route('system.hotels')->with('success', 'Hotel created successfully!');
    }
}

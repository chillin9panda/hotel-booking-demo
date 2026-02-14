<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\GuestDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $query = Guest::where('hotel_id', Auth::user()->hotel_id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhere('id_number', 'like', "%{$search}%");
            });
        }

        $guests = $query->latest()->paginate(10)->withQueryString();

        return view('front-desk.guests', compact('guests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'phone_number' => 'required|string',
            'email' => 'nullable|email',
            'id_number' => 'required|string',
            'documents.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $guest = Guest::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'id_number' => $request->id_number,
            'hotel_id' => Auth::user()->hotel_id,
            'added_by' => Auth::id(),
        ]);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('guest-documents', 'public');
                GuestDocument::create([
                    'guest_id' => $guest->id,
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'hotel_id' => Auth::user()->hotel_id,
                    'added_by' => Auth::user()->id,
                ]);
            }
        }

        return back()->with('success', 'Guest Added');
    }

    public function show(Request $request)
    {
        $guest = Guest::with(['addedBy', 'documents'])
            ->where('hotel_id', Auth::user()->hotel_id)
            ->where('id', $request->id)
            ->firstOrFail();

        return view('front-desk.guest-details', compact('guest'));
    }
}

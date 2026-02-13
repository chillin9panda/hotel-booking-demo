<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\GuestDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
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
}

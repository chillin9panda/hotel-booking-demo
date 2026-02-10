<?php

namespace App\Http\Controllers;

use App\Models\AssignedRoles;
use App\Models\Hotel;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('hotel')
            ->latest()
            ->paginate(10);

        return view('system.users', compact('users'));
    }

    public function create()
    {
        $hotels = Hotel::orderBy('name')->get();
        $roles = Role::where('is_deleted', false)->get();
        return view('system.users-create', compact('hotels', 'roles'));
    }

    public function store(Request $request)
    {
        $role = Role::find($request->role_id);
        $isAdmin = $role && in_array($role->name, ['Super Admin', 'Sub Admin']);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:10',
            'role_id'   => 'required|exists:roles,id',
            'hotel_id'  => $isAdmin ? 'nullable' : 'required|exists:hotels,id',
        ]);

        $user = User::create([
            'first_name'   => $validated['first_name'],
            'last_name'    => $validated['last_name'],
            'email'        => $validated['email'],
            'password'     => Hash::make(env('DEFAULT_USER_PASSWORD', 'password123')),
            'phone_number' => $validated['phone_number'],
            'hotel_id'     => $isAdmin ? null : $validated['hotel_id'],
            'added_by'     => Auth::id(),
            'is_system_active' => true,
        ]);

        AssignedRoles::create([
            'user_id'        => $user->id,
            'role_id'        => $request->role_id,
            'assigned_by_id' => Auth::id(),
            'is_active'      => true,
            'hotel_id'       => $isAdmin ? null : $validated['hotel_id'],
        ]);

        return redirect()->route('system.users')->with('success', 'User created successfully.');
    }

    public function show(Request $request)
    {
        $id = $request->query('id');

        $user = User::with([
            'hotel',
            'addedBy',
            'assignedRoles.role',
            'assignedRoles.assignedBy',
            'assignedRoles.hotel'
        ])->findOrFail($id);

        return view('system.user-details', compact('user'));
    }
}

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

        $currentRoleIds = $user->assignedRoles->pluck('role_id')->toArray();
        $availableRolesQuery = Role::whereNotIn('id', $currentRoleIds)
            ->where('is_deleted', false);

        if (!$user->hotel_id) {
            $availableRolesQuery->whereIn('name', ['Super Admin', 'Sub Admin']);
        } else {
            $availableRolesQuery->whereNotIn('name', ['Super Admin', 'Sub Admin']);
        }
        $availableRoles = $availableRolesQuery->get();

        return view('system.user-details', compact('user', 'availableRoles'));
    }

    public function toggleRoleStatus(Request $request)
    {
        $assignment = AssignedRoles::findOrFail($request->assignment_id);

        $assignment->update([
            'is_active' => !$assignment->is_active
        ]);

        $status = $assignment->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Role has been {$status}.");
    }

    public function assignRoles(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_ids' => 'required|array',
            'role_ids.*' => 'exists:roles,id',
        ]);

        foreach ($request->role_ids as $roleId) {
            AssignedRoles::create([
                'user_id' => $request->user_id,
                'role_id' => $roleId,
                'assigned_by_id' => Auth::id(),
                'is_active' => true,
                'hotel_id' => User::find($request->user_id)->hotel_id,
            ]);
        }

        return back()->with('success', 'Roles assigned successfully.');
    }
}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <div class="flex items-center space-x-4">
                {{-- Back to Staff List --}}
                <a href="{{ route('management.users') }}" class="p-2 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50 transition">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ $user->first_name }} {{ $user->last_name }}
                </h2>
            </div>
            {{-- Status Badge --}}
            <span class="inline-flex items-center rounded-xl px-4 py-2 text-xs font-bold ring-1 ring-inset {{ $user->is_active ? 'bg-green-100 text-green-700 ring-green-600/20' : 'bg-red-100 text-red-700 ring-red-600/20' }}">
                {{ $user->is_active ? 'EMPLOYED' : 'INACTIVE' }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Column 1: Staff Profile --}}
                <div class="lg:col-span-1">
                    <div class="bg-white shadow-sm border border-gray-200 rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="font-bold text-gray-900">Staff Profile</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Email Address</label>
                                <p class="text-sm font-medium text-gray-900">{{ $user->email }}</p>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Phone Number</label>
                                <p class="text-sm font-medium text-gray-900">{{ $user->phone_number ?? 'Not Provided' }}</p>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Assigned Hotel</label>
                                <p class="text-sm font-bold text-indigo-600">{{ $user->hotel->name ?? 'Unassigned' }}</p>
                            </div>

                            <hr class="border-gray-100">

                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Onboarded By</label>
                                <p class="text-sm text-gray-700">
                                    {{ $user->addedBy->first_name ?? 'System' }} {{ $user->addedBy->last_name ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Column 2: Permissions / Roles --}}
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-sm border border-gray-200 rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                            <h3 class="font-bold text-gray-900">Permissions & Roles</h3>
                            {{-- Managers usually just see or toggle, but if you want them to assign: --}}
                            <button @click="$dispatch('open-modal', 'assign-role')" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                                + Update Roles
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50 text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                                    <tr>
                                        <th class="px-6 py-3">Role Name</th>
                                        <th class="px-6 py-3">Granted On</th>
                                        <th class="px-6 py-3 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($user->assignedRoles as $assignment)
                                        <tr class="text-sm">
                                            <td class="px-6 py-4 font-bold text-gray-900">
                                                {{ $assignment->role->name }}
                                            </td>
                                            <td class="px-6 py-4 text-gray-500">
                                                {{ $assignment->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                {{-- Simplified Toggle Trigger --}}
                                                <button class="px-3 py-1 rounded-full text-[10px] font-black {{ $assignment->is_active ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                                                    {{ $assignment->is_active ? 'ACTIVE' : 'DISABLED' }}
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-12 text-center">
                                                <p class="text-gray-400 italic text-sm">This staff member has no specific roles assigned yet.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Recent Activity Placeholder (Managers love this) --}}
                    <div class="mt-8">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Recent Actions</h4>
                        <div class="bg-white border border-gray-200 rounded-2xl p-6">
                            <p class="text-sm text-gray-500 italic text-center">Logs for this user's hotel activity (room changes, bookings) will appear here.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

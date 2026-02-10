<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <div class="flex items-center space-x-4">
                <a href="{{ route('system.users') }}" class="p-2 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50 transition">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ $user->first_name }} {{ $user->last_name }}
                </h2>
            </div>
            <span class="inline-flex items-center rounded-xl px-4 py-2 text-xs font-bold ring-1 ring-inset {{ $user->is_system_active ? 'bg-green-100 text-green-700 ring-green-600/20' : 'bg-red-100 text-red-700 ring-red-600/20' }}">
                {{ $user->is_system_active ? 'SYSTEM ACTIVE' : 'SYSTEM INACTIVE' }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Column 1: Core User Details --}}
                <div class="lg:col-span-1">
                    <div class="bg-white shadow-md border border-gray-200 rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="font-bold text-gray-900">Account Information</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="text-xs font-bold text-gray-400 uppercase">Email Address</label>
                                <p class="text-sm font-medium text-indigo-600">{{ $user->email }}</p>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-400 uppercase">Phone Number</label>
                                <p class="text-sm font-medium text-gray-900">{{ $user->phone_number }}</p>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-400 uppercase">Primary Hotel</label>
                                <div class="mt-1">
                                    @if($user->hotel)
                                        <a href="{{ route('system.hotel.show', ['id' => $user->hotel->id]) }}" class="text-sm font-bold text-indigo-600 hover:underline">
                                            {{ $user->hotel->name }} &rarr;
                                        </a>
                                    @else
                                        <p class="text-sm text-gray-400 italic">No Hotel Assigned</p>
                                    @endif
                                </div>
                            </div>
                            <hr class="border-gray-100">
                            <div>
                                <label class="text-xs font-bold text-gray-400 uppercase">Account Created By</label>
                                <div class="mt-1">
                                    @if($user->addedBy)
                                        <a href="{{ route('system.users.show', ['id' => $user->addedBy->id]) }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600">
                                            {{ $user->addedBy->first_name }} {{ $user->addedBy->last_name }}
                                        </a>
                                    @else
                                        <p class="text-sm text-gray-400">System Genesis</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Column 2 & 3: Assigned Roles Table --}}
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-md border border-gray-200 rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                            <h3 class="font-bold text-gray-900">Role Assignments</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    <tr>
                                        <th class="px-6 py-3">Role</th>
                                        <th class="px-6 py-3">Scope (Hotel)</th>
                                        <th class="px-6 py-3">Assigned By</th>
                                        <th class="px-6 py-3 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($user->assignedRoles as $assignment)
                                        <tr class="text-sm">
                                            <td class="px-6 py-4 font-bold text-gray-900">
                                                {{ $assignment->role->name ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4">
                                                @if($assignment->hotel)
                                                    <a href="{{ route('system.hotel.show', ['id' => $assignment->hotel->id]) }}" class="text-indigo-600 hover:underline">
                                                        {{ $assignment->hotel->name }}
                                                    </a>
                                                @else
                                                    <span class="text-gray-400 italic">Global Access</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                @if($assignment->assignedBy)
                                                    <a href="{{ route('system.users.show', ['id' => $assignment->assignedBy->id]) }}" class="hover:text-indigo-600">
                                                        {{ $assignment->assignedBy->first_name }}
                                                    </a>
                                                @else
                                                    <span class="text-gray-400 text-xs italic">System</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="px-2 py-1 rounded-md text-[10px] font-bold {{ $assignment->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-50 text-gray-500' }}">
                                                    {{ $assignment->is_active ? 'ACTIVE' : 'EXPIRED' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-8 text-center text-gray-400 italic">No roles currently assigned.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

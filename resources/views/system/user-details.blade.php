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
                <div class="lg:col-span-2" x-data="{
                    assignModal: false,
                    search: '',
                    roles: {{ $availableRoles->toJson() }},
                    get filteredRoles() {
                        return this.roles.filter(r => r.name.toLowerCase().includes(this.search.toLowerCase()))
                    }
                }">
                    <div class="bg-white shadow-md border border-gray-200 rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                            <h3 class="font-bold text-gray-900">Role Assignments</h3>
                                <button
                                @click="assignModal = true" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-700 transition">
                                    <svg
                                        class="w-4 h-4 mr-1"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path d="M12 4v16m8-8H4" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"/>

                                    </svg>
                                        Assign Role
                                </button>
                        {{-- Assign Role Modal --}}
                            <template x-teleport="body">
                                <div x-show="assignModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm" x-cloak>
                                    <div @click.away="assignModal = false" class="bg-white rounded-2xl shadow-xl max-w-md w-full overflow-hidden transform transition-all">
                                        <form action="{{ route('system.user.role.assign-bulk') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $user->id }}">

                                            <div class="p-6 border-b border-gray-100">
                                                <h3 class="text-lg font-bold text-gray-900">Assign New Roles</h3>
                                                <p class="text-xs text-gray-500">Select multiple roles to add to {{ $user->first_name }}.</p>
                                            </div>

                                            {{-- Search Bar --}}
                                            <div class="px-6 py-3 bg-gray-50 border-b border-gray-100">
                                                <div class="relative">
                                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                    </span>
                                                    <input type="text" x-model="search" placeholder="Search available roles..."
                                                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                                </div>
                                            </div>

                                            {{-- Roles Checklist --}}
                                            <div class="max-h-60 overflow-y-auto px-6 py-2">
                                                <template x-for="role in filteredRoles" :key="role.id">
                                                    <label class="flex items-center py-3 border-b border-gray-50 last:border-0 cursor-pointer group">
                                                        <input type="checkbox" name="role_ids[]" :value="role.id"
                                                            class="w-5 h-5 text-indigo-600 border-gray-300 rounded-lg focus:ring-indigo-500">
                                                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-indigo-600 transition" x-text="role.name"></span>
                                                    </label>
                                                </template>
                                                <div x-show="filteredRoles.length === 0" class="py-8 text-center text-sm text-gray-400 italic">
                                                    No matching roles found.
                                                </div>
                                            </div>

                                            <div class="p-6 bg-gray-50 flex space-x-3">
                                                <button type="button" @click="assignModal = false" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-xl font-semibold hover:bg-gray-100 transition">
                                                    Cancel
                                                </button>
                                                <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 shadow-md transition">
                                                    Add Selected
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="overflow-x-auto" x-data="{
                                    showModal: false,
                                    actionUrl: '{{ route('system.user.role.toggle') }}',
                                    assignmentId: '',
                                    roleName: '',
                                    targetStatus: ''
                                }">
                            <table class="w-full text-left">
                                <thead
                                    class="bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider">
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
                                            <button type="button"
                                                @click="
                                                    showModal = true;
                                                    assignmentId = '{{ $assignment->id }}';
                                                    roleName = '{{ $assignment->role->name }}';
                                                    targetStatus = '{{ $assignment->is_active ? 'inactive' : 'active' }}';
                                                "
                                                class=
                                                "px-2 py-1 rounded-md text-[10px] font-bold transition-transform active:scale-95 {{ $assignment->is_active ? 'bg-green-50 text-green-700 ring-1 ring-green-600/20' : 'bg-red-50 text-red-700 ring-1 ring-red-600/20' }}">
                                                {{ $assignment->is_active ? 'ACTIVE' : 'INACTIVE' }}
                                            </button>

                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-8 text-center text-gray-400 italic">No roles currently assigned.</td>
                                        </tr>
                                    @endforelse
                                </tbody>

                                {{-- Confirmation Modal --}}
                                <template x-teleport="body">
                                    <div
                                        x-show="showModal"
                                        class=
                                        "fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
                                        x-cloak>
                                        <div @click.away="showModal = false" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 transform transition-all">
                                            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-indigo-100 rounded-full mb-4">
                                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>

                                            <h3 class="text-lg font-bold text-center text-gray-900">Confirm Status Change</h3>
                                            <p class="mt-2 text-sm text-center text-gray-500">
                                                Are you sure you want to make the role <span class="font-bold text-gray-800" x-text="roleName"></span>
                                                <span class="font-bold uppercase" :class="targetStatus === 'active' ? 'text-green-600' : 'text-red-600'" x-text="targetStatus"></span>
                                                for {{ $user->first_name }}?
                                            </p>

                                            <div class="mt-6 flex space-x-3">
                                                <button @click="showModal = false" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 transition">
                                                    Cancel
                                                </button>
                                                <form :action="actionUrl" method="POST" class="flex-1">
                                                    @csrf
                                                    <input type="hidden" name="assignment_id" :value="assignmentId">
                                                    <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 shadow-md transition">
                                                        Yes, Change
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                                        </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

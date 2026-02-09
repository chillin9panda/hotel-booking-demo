<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <div class="flex items-center space-x-4">
                <a href="{{ route('system.hotels') }}" class="p-2 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50 transition">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ $hotel->name }}
                </h2>
            </div>
            <div class="flex space-x-3">
                {{-- Placeholder for Edit button --}}
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 hover:bg-gray-50 shadow-sm transition">
                    Edit Details
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Main Information Table --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white shadow-md border border-gray-200 rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="font-bold text-gray-900">General Information</h3>
                        </div>
                        <table class="w-full text-left border-collapse">
                            <tbody class="divide-y divide-gray-100">
                                <tr>
                                    <th class="px-6 py-4 text-sm font-semibold text-gray-500 w-1/3">Hotel Name</th>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $hotel->name }}</td>
                                </tr>
                                <tr>
                                    <th class="px-6 py-4 text-sm font-semibold text-gray-500">Slug / URL</th>
                                    <td class="px-6 py-4 text-sm text-gray-500 italic">{{ $hotel->slug }}</td>
                                </tr>
                                <tr>
                                    <th class="px-6 py-4 text-sm font-semibold text-gray-500">Email Address</th>
                                    <td class="px-6 py-4 text-sm text-indigo-600 font-medium">{{ $hotel->email }}</td>
                                </tr>
                                <tr>
                                    <th class="px-6 py-4 text-sm font-semibold text-gray-500">Phone Number</th>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $hotel->phone_number }}</td>
                                </tr>
                                <tr>
                                    <th class="px-6 py-4 text-sm font-semibold text-gray-500">Physical Address</th>
                                    <td class="px-6 py-4 text-sm text-gray-900 leading-relaxed">{{ $hotel->address }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Sidebar Details (Status & Meta) --}}
                <div class="space-y-6">
                    <div class="bg-white shadow-md border border-gray-200 rounded-2xl p-6">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Current Status</label>
                        @php
                            $color = match($hotel->status->value) {
                                'Active'    => 'bg-green-100 text-green-700 ring-green-600/20',
                                'Suspended' => 'bg-red-100 text-red-700 ring-red-600/20',
                                'Trial'     => 'bg-blue-100 text-blue-700 ring-blue-600/20',
                                default     => 'bg-gray-100 text-gray-700 ring-gray-600/20',
                            };
                        @endphp
                        <span class="inline-flex items-center rounded-xl px-4 py-2 text-sm font-bold ring-1 ring-inset {{ $color }} w-full justify-center">
                            {{ strtoupper($hotel->status->value) }}
                        </span>

                        <hr class="my-6 border-gray-100">

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Added By</label>
                                <p class="text-sm font-medium text-gray-700">{{ $hotel->user?->name ?? 'System Admin' }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Registered On</label>
                                <p class="text-sm font-medium text-gray-700">{{ $hotel->created_at->format('M d, Y @ H:i') }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Time Zone</label>
                                <p class="text-sm font-medium text-gray-700">{{ $hotel->time_zone ?? 'Not Set' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Action Card --}}
                    <div class="bg-indigo-900 rounded-2xl p-6 text-white shadow-lg">
                        <h4 class="font-bold mb-2">Property Management</h4>
                        <p class="text-indigo-200 text-xs mb-4">Manage rooms, bookings, and staff permissions for this property.</p>
                        <button class="w-full py-2 bg-indigo-500 hover:bg-indigo-400 rounded-lg text-sm font-bold transition">
                            Open Property Dashboard
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

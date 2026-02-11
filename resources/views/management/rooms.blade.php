<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Room Management') }}
            </h2>
            <a href="{{ route('management.rooms-create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-md transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Room
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Search Bar --}}
            <div class="mb-6">
                <form action="{{ route('management.rooms') }}" method="GET" class="relative max-w-md">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search rooms..."
                           class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-2xl leading-5 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition">
                </form>
            </div>

            <div class="bg-white shadow-md border border-gray-200 rounded-2xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Room Name</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Price</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($rooms as $index => $room)
                            <tr onclick="window.location='{{ route('management.room-details', ['id' => $room->id]) }}'"
                                class="group cursor-pointer hover:bg-indigo-50/30 transition-all">
                                <td class="px-6 py-4 text-sm text-gray-400">
                                    {{ $rooms->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-gray-900 group-hover:text-indigo-600 transition">
                                        {{ $room->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $room->roomType->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusClasses = match($room->status) {
                                            'Available' => 'bg-green-100 text-green-700 ring-green-600/20',
                                            'Occupied'  => 'bg-blue-100 text-blue-700 ring-blue-600/20',
                                            'Cleaning'  => 'bg-yellow-100 text-yellow-700 ring-yellow-600/20',
                                            default     => 'bg-red-100 text-red-700 ring-red-600/20'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-bold ring-1 ring-inset {{ $statusClasses }}">
                                        {{ strtoupper($room->status->value) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-sm font-bold text-gray-900">
                                        {{ number_format($room->price, 2) }}
                                    </span>
                                    <span class="text-[10px] text-gray-400 ml-1">ETB</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">
                                    No rooms found matching your criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    {{ $rooms->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">Front Desk: Room List</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Search & Filter Bar --}}
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200">
                <form action="{{ route('front-desk.rooms') }}" method="GET" class="flex gap-4">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search Room..."
                           class="flex-1 rounded-xl border-gray-300 text-sm">

                    <select name="status" class="rounded-xl border-gray-300 text-sm w-48">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->value }}" @selected(request('status') == $status->value)>
                                {{ $status->name }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-xl text-sm font-bold">
                        Filter
                    </button>
                </form>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-[10px]">
                        <tr>
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">Room Name</th>
                            <th class="px-6 py-4">Type</th>
                            <th class="px-6 py-4 text-right">Price</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($rooms as $room)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4 text-gray-400">
                                    {{ ($rooms->currentPage() - 1) * $rooms->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $room->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $room->roomType->name }}</td>
                                <td class="px-6 py-4 text-right font-black">
                                    {{ number_format($room->price, 0) }} <span class="text-[9px] text-gray-400">ETB</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                                        {{ $room->status->value === 'available' ? 'bg-emerald-50 text-emerald-600' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $room->status->value }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">No rooms found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-100">
                    {{ $rooms->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

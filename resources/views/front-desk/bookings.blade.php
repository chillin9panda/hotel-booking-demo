<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800">Front Desk Bookings</h2>
            <a href="{{ route('front-desk.booking-create') }}"
                class="bg-indigo-600 text-white px-6 py-2 rounded-xl text-sm font-bold shadow-sm hover:bg-indigo-700 transition">
                + Create Booking
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Search Bar --}}
            <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm">
                <form action="{{ route('front-desk.bookings') }}" method="GET" class="flex gap-4">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search guest name, phone, or email..."
                           class="flex-1 rounded-xl border-gray-300 text-sm focus:ring-indigo-500">
                    <button type="submit" class="bg-gray-800 text-white px-8 py-2 rounded-xl text-sm font-bold">Search</button>
                </form>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">#</th>

                            {{-- Sortable Headers Logic --}}
                            @foreach([
                                'guest_id' => 'Guest Name',
                                'check_in' => 'Check In',
                                'check_out' => 'Check Out',
                                'status' => 'Status'
                            ] as $field => $label)
                                <th class="px-6 py-4">
                                    @php
                                        $currentSort = request('sort');
                                        $currentDir = request('direction', 'asc');
                                        $isCurrent = $currentSort === $field;
                                        $nextDir = ($isCurrent && $currentDir === 'asc') ? 'desc' : 'asc';
                                    @endphp
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => $field, 'direction' => $nextDir]) }}"
                                       class="flex items-center gap-1 hover:text-indigo-600 transition">
                                        {{ $label }}
                                        @if($isCurrent)
                                            <span class="text-indigo-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                                        @else
                                            <span class="text-gray-300">↕</span>
                                        @endif
                                    </a>
                                </th>
                            @endforeach

                            <th class="px-6 py-4">Phone</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($bookings as $booking)
                            <tr class="hover:bg-indigo-50/40 transition cursor-pointer"
                                onclick="window.location='{{ url('front-desk/booking?id=' . $booking->id) }}'">

                                <td class="px-6 py-4 text-gray-400">
                                    {{ ($bookings->currentPage() - 1) * $bookings->perPage() + $loop->iteration }}
                                </td>

                                <td class="px-6 py-4">
                                    {{-- stopPropagation prevents the row click from firing --}}
                                    <a href="{{ url('front-desk/guest?id=' . $booking->guest->id) }}"
                                       onclick="event.stopPropagation();"
                                       class="font-bold text-indigo-600 hover:underline">
                                         {{ $booking->guest->first_name }} {{ $booking->guest->last_name }}
                                    </a>
                                </td>

                                <td class="px-6 py-4 text-gray-600">{{ $booking->guest->phone_number }}</td>
                                <td class="px-6 py-4 font-medium">{{ $booking->check_in_date->format('d M, Y') }}</td>
                                <td class="px-6 py-4 font-medium">{{ $booking->check_out_date->format('d M, Y') }}</td>

                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                                        {{ $booking->status === 'confirmed' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-400 italic">No bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination with existing query params --}}
                <div class="p-4 bg-gray-50/50 border-t border-gray-100">
                    {{ $bookings->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

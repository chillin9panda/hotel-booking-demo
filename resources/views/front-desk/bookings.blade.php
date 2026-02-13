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
        {{-- Search & Filter Bar --}}
        <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm">
                <form
                    action="{{ route('front-desk.bookings') }}" method="GET"
                    class="flex flex-wrap gap-4 items-center">

        {{-- Search Input --}}
        <div class="flex-1 min-w-[300px]">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search guest name, phone, or email..."
                   class="w-full rounded-xl border-gray-300 text-sm focus:ring-indigo-500">
        </div>

        {{-- Dynamic Status Filter --}}
        <div class="w-48">
            <select name="status_filter" onchange="this.form.submit()"
                    class="w-full rounded-xl border-gray-300 text-sm focus:ring-indigo-500">
                <option value="">All Statuses</option>
                @foreach(\App\Enums\BookingStatus::cases() as $status)
                    <option value="{{ $status->value }}"
                        {{ request('status_filter') === $status->value ? 'selected' : '' }}>
                        {{ $status->value }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="bg-gray-800 text-white px-8 py-2 rounded-xl text-sm font-bold hover:bg-black transition">
            Apply
        </button>

        {{-- Reset / Clear Filters --}}
        @if(request()->anyFilled(['search', 'status_filter']))
            <a href="{{ route('front-desk.bookings') }}"
               class="text-sm text-gray-400 hover:text-red-600 font-medium transition flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Clear
            </a>
        @endif
    </form>
</div>

            {{-- Table --}}
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead
                        class="bg-gray-50 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
<tr>
            {{-- 1. Index --}}
            <th class="px-6 py-4">#</th>

            {{-- 2. Guest Name (Sortable) --}}
            <th class="px-6 py-4">
                @php
                    $field = 'guest_id';
                    $currentSort = request('sort');
                    $currentDir = request('direction', 'asc');
                    $isCurrent = $currentSort === $field;
                    $nextDir = ($isCurrent && $currentDir === 'asc') ? 'desc' : 'asc';
                @endphp
                <a href="{{ request()->fullUrlWithQuery(['sort' => $field, 'direction' => $nextDir]) }}"
                   class="flex items-center gap-1 hover:text-indigo-600 transition">
                    Guest Name
                    @if($isCurrent)
                        <span class="text-indigo-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                    @else
                        <span class="text-gray-300">↕</span>
                    @endif
                </a>
            </th>

            {{-- 3. Phone (Static Header) --}}
            <th class="px-6 py-4">Phone</th>

            {{-- 4, 5, 6. Sortable Date and Status Headers --}}
            @foreach([
                'check_in_date' => 'Check In',
                'check_out_date' => 'Check Out',
            ] as $field => $label)
                <th class="px-6 py-4">
                    @php
                        $isCurrent = request('sort') === $field;
                        $nextDir = ($isCurrent && request('direction', 'asc') === 'asc') ? 'desc' : 'asc';
                    @endphp
                    <a href="{{ request()->fullUrlWithQuery(['sort' => $field, 'direction' => $nextDir]) }}"
                       class="flex items-center gap-1 hover:text-indigo-600 transition">
                        {{ $label }}
                        @if($isCurrent)
                            <span class="text-indigo-600">{{ request('direction') === 'asc' ? '↑' : '↓' }}</span>
                        @else
                            <span class="text-gray-300">↕</span>
                        @endif
                    </a>
                </th>
            @endforeach
                            <th class="px-6 py-4">Status</th>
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
                            <td class="px-6 py-4 font-medium">
                                {{ $booking->check_in_date->format('d M, Y') }}</td>
                            <td class="px-6 py-4 font-medium">
                                {{ $booking->check_out_date->format('d M, Y') }}
                            </td>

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

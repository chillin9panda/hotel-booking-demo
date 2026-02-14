<x-app-layout>
    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            {{-- Header & Action Button --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Guest Directory</h1>
                    <p class="text-sm text-gray-500">Manage and view all registered hotel guests.</p>
                </div>
                <a href="{{ url('front-desk/guest/create') }}"
                   class="inline-flex items-center justify-center bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add New Guest
                </a>
            </div>

            {{-- Search Bar --}}
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-6">
                <form action="{{ url()->current() }}" method="GET" class="flex gap-2">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Search by name, email, or phone..."
                               class="w-full pl-10 pr-4 py-2 rounded-xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    </div>
                    <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-xl text-sm font-bold hover:bg-black transition">
                        Search
                    </button>
                    @if(request('search'))
                        <a href="{{ url()->current() }}" class="flex items-center px-3 text-gray-400 hover:text-red-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </form>
            </div>

            {{-- Table Container --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-400 font-bold uppercase text-[10px] tracking-widest border-b border-gray-50">
                            <tr>
                                <th class="px-6 py-4 w-16">#</th>
                                <th class="px-6 py-4">Guest Name</th>
                                <th class="px-6 py-4">Phone Number</th>
                                <th class="px-6 py-4 hidden md:table-cell">Email Address</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($guests as $guest)
                                <tr class="hover:bg-indigo-50/30 transition cursor-pointer group"
                                    onclick="window.location='{{ url('front-desk/guest?id=' . $guest->id) }}'">

                                    <td class="px-6 py-4 text-gray-400">
                                        {{ ($guests->currentPage() - 1) * $guests->perPage() + $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-800">{{ $guest->first_name }} {{ $guest->last_name }}</div>
                                        <div class="text-[10px] text-gray-400 md:hidden">{{ $guest->email }}</div>
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 font-medium">
                                        {{ $guest->phone_number }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-500 hidden md:table-cell">
                                        {{ $guest->email ?? 'N/A' }}
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <span class="text-indigo-600 opacity-0 group-hover:opacity-100 transition font-bold text-xs uppercase">
                                            View Details →
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="text-gray-400 italic">No guests found matching your criteria.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-6 bg-gray-50/50 border-t border-gray-50">
                    {{ $guests->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

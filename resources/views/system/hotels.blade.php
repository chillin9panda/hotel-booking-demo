<x-app-layout>
    <x-slot name="header">
        <div class="max-w-7xl mx-auto flex flex-row items-center justify-between w-full">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Hotel Directory') }}
            </h2>
            <a href="{{ route('system.hotels.create') }}"
               style="background-color: #4f46e5;"
               class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg font-semibold text-sm text-white shadow-md hover:bg-indigo-800 transition-all duration-200">
                <svg class="w-5 h-5 mr-1.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Add Hotel
            </a>
        </div>
    </x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="mb-6 w-full flex justify-center">
            <div class="relative w-full group">
                <input type="text"
                       placeholder="Search with name, phone number, email . . ."
                       class="block w-full pl-4 pr-12 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm shadow-sm transition-all"
                >
                <button
                    class="absolute inset-y-1 right-1 px-4 flex items-center bg-gray-100 hover:bg-indigo-600 hover:text-white text-gray-500 rounded-lg transition-colors duration-200">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>

                </button>
            </div>
        </div>


{{-- Table Wrapper --}}
<div class="bg-white shadow-md border border-gray-200 rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-widest w-16">#</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-widest">Name</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-widest">Phone Number</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-widest">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($hotels as $index => $hotel)
                    <tr onclick="window.location='{{ route('system.hotel.show', ['id' => $hotel->id]) }}'"
                        class="group cursor-pointer hover:bg-indigo-50/30 transition-all">

                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-400 font-medium">
                            {{ ($hotels->currentPage() - 1) * $hotels->perPage() + $loop->iteration }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="text-sm font-bold text-gray-900">{{ $hotel->name }}</div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600">
                            {{ $hotel->phone_number }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @php
                                $color = match($hotel->status) {
                                    'active' => 'bg-green-100 text-green-700 ring-green-600/20',
                                    'suspended' => 'bg-red-100 text-red-700 ring-red-600/20',
                                    default => 'bg-gray-100 text-gray-700 ring-gray-600/20',
                                };
                            @endphp
                            <span class="inline-flex items-center rounded-md px-3 py-1 text-xs font-bold ring-1 ring-inset {{ $color }}">
                                {{ strtoupper($hotel->status->value) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        {{-- Centering the empty state message across all 4 columns --}}
                        <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic font-medium">
                            <div class="flex flex-col items-center justify-center">
                                <span>No hotels found. Click "Add Hotel" to begin.</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($hotels->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            {{ $hotels->links() }}
        </div>
    @endif
</div>

            </div>
        </div>

    </div>
</x-app-layout>

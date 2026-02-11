<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ $room->name }} <span class="text-gray-400 text-lg font-normal">Details</span>
            </h2>
            <a href="{{ route('management.rooms') }}" class="text-sm font-bold text-gray-500 hover:text-gray-700">
                &larr; Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ showPriceModal: false, showStatusModal: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Stats Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Status & Type Card --}}
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Current Status</p>
                            <span @click="showStatusModal = true"
                                  class="cursor-pointer px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-600 uppercase hover:bg-indigo-100 transition inline-block">
                                {{ $room->status->value }}
                            </span>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Room Type</p>
                            <p class="text-lg font-bold text-gray-800">{{ $room->roomType->name }}</p>
                        </div>
                    </div>

                    {{-- Added By Section --}}
                    <div class="mt-6 pt-4 border-t border-gray-50">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Added By</p>
                        <a href="{{ route('management.room-details', ['id' => $room->creator->id]) }}"
                           class="text-sm font-bold text-indigo-600 hover:text-indigo-800 flex items-center mt-1 group">
                            {{ $room->creator->first_name }} {{ $room->creator->last_name }}
                            <svg class="w-3 h-3 ml-1 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Price Card --}}
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex justify-between items-center">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Base Price</p>
                        <p class="text-3xl font-black text-gray-900">
                            {{ number_format($room->price, 2) }} <span class="text-sm font-medium text-gray-500">ETB</span>
                        </p>
                    </div>
                    <button @click="showPriceModal = true" class="px-4 py-2 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-lg hover:bg-indigo-100 transition">
                        Change Price
                    </button>
                </div>
            </div>

            {{-- History Section --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Price History --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="font-bold text-gray-800">Price History</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-[10px]">
                                <tr>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">By</th>
                                    <th class="px-6 py-3 text-right">From/To</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($room->priceChangeLogs as $log)
                                    <tr>
                                        <td class="px-6 py-4">
                                            <span class="block text-gray-800 font-medium text-xs">{{ $log->created_at->format('M d, Y') }}</span>
                                            <span class="text-[10px] text-gray-400 italic">{{ $log->reason }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                        <a href="{{ route('management.room-details',
                                            ['id' => $log->changed_by]) }}"
                                            class="text-indigo-600 font-bold text-[10px] hover:underline">
                                                {{ $log->changer->first_name }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="text-gray-400 text-xs line-through">{{ number_format($log->from, 0) }}</span>
                                            <span class="text-emerald-600 font-bold ml-1">{{ number_format($log->to, 0) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-6 py-8 text-center text-gray-400 italic">No history</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Status History --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="font-bold text-gray-800">Status History</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-[10px]">
                                <tr>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">By</th>
                                    <th class="px-6 py-3">Change</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($room->statusChangeLogs ?? [] as $log)
                                    <tr>
                                    <td class="px-6 py-4 text-gray-500 text-xs">
                                        {{ $log->created_at->format('M d, Y') }}
                                    </td>
                                        <td class="px-6 py-4">
                                        <a
                                            href=
                                            "{{ route('management.user-details',
                                            ['id' => $log->changed_by]) }}"
                                            class="text-indigo-600 font-bold text-[10px] hover:underline">
                                                {{ $log->changer->first_name }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-1">
                                            <span class="text-[9px] uppercase font-bold text-gray-400">
                                                {{ $log->from }}
                                            </span>
                                                <span class="text-gray-300">→</span>
                                            <span class="text-[9px] uppercase font-bold text-indigo-600">
                                                {{ $log->to }}
                                            </span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-6 py-8 text-center text-gray-400 italic">No history</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modals (Price and Status) --}}
        <template x-teleport="body">
            <div x-show="showPriceModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm">
                <div @click.away="showPriceModal = false" class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Update Price</h3>
                    <form action="{{ route('management.rooms.update-price', $room) }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Current Price</label>
                                <input type="text" value="{{ number_format($room->price, 2) }} ETB" disabled class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-500">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">New Price (ETB)</label>
                                <input type="number" step="0.01" name="price" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Reason</label>
                                <input type="text" name="reason" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div class="flex space-x-3 pt-4">
                                <button type="button" @click="showPriceModal = false" class="flex-1 px-4 py-3 text-sm font-bold text-gray-500 hover:bg-gray-50 rounded-xl">Cancel</button>
                                <button type="submit" class="flex-1 px-4 py-3 bg-indigo-600 text-white text-sm font-bold rounded-xl shadow-lg">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        <template x-teleport="body">
            <div x-show="showStatusModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm">
                <div @click.away="showStatusModal = false" class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Update Status</h3>
                    <form action="{{ route('management.rooms.update-status', $room) }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">
                                    Current Status
                                </label>
                                <div
                                    class=
                                    "px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-500 font-bold uppercase">
                                    {{ $room->status->value }}
                                </div>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">New Status</label>
                                <select name="status" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                    <option value="" disabled selected>-- Select --</option>
                                    @foreach($statuses as $status)
                                        @if($status->value !== $room->status->value)
                                            <option value="{{ $status->value }}">{{ $status->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Reason</label>
                                <input type="text" name="reason" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div class="flex space-x-3 pt-4">
                                <button type="button" @click="showStatusModal = false" class="flex-1 px-4 py-3 text-sm font-bold text-gray-500 hover:bg-gray-50 rounded-xl">Cancel</button>
                                <button type="submit" class="flex-1 px-4 py-3 bg-indigo-600 text-white text-sm font-bold rounded-xl shadow-lg">Change</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>

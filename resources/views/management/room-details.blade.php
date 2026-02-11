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

                {{-- Status Card (Clickable) --}}
                <div @click="showStatusModal = true" class="group bg-white p-6 rounded-2xl border border-gray-200 shadow-sm cursor-pointer hover:border-indigo-300 transition-all relative overflow-hidden">
                    <div class="absolute right-4 top-4 text-indigo-400 opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Current Status</p>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-600 uppercase">
                        {{ $room->status->value }}
                    </span>
                    <p class="mt-4 text-[10px] text-indigo-500 font-bold uppercase">Click to change</p>
                </div>

                {{-- Price Card (With Link) --}}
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

            {{-- History Section: Side by Side on Desktop, Stacked on Mobile --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Price History --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="font-bold text-gray-800 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Price History
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-[10px]">
                                <tr>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3 text-right">From</th>
                                    <th class="px-6 py-3 text-right">To</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($room->priceChangeLogs as $log)
                                    <tr>
                                        <td class="px-6 py-4 text-gray-500 text-xs">{{ $log->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 text-right text-gray-400">{{ number_format($log->from, 2) }}</td>
                                        <td class="px-6 py-4 text-right font-bold text-emerald-600">{{ number_format($log->to, 2) }}</td>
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
                        <h3 class="font-bold text-gray-800 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Status History
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-[10px]">
                                <tr>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">Old Status</th>
                                    <th class="px-6 py-3">New Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($room->statusChangeLogs ?? [] as $log) {{-- Ensure you have this relationship --}}
                                    <tr>
                                        <td class="px-6 py-4 text-gray-500 text-xs">{{ $log->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4"><span class="px-2 py-0.5 rounded-md bg-gray-100 text-[10px] uppercase font-bold text-gray-500">{{ $log->from }}</span></td>
                                        <td class="px-6 py-4"><span class="px-2 py-0.5 rounded-md bg-indigo-50 text-[10px] uppercase font-bold text-indigo-600">{{ $log->to }}</span></td>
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

        {{-- PRICE CHANGE MODAL --}}
        <template x-teleport="body">
            <div x-show="showPriceModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm">
                <div @click.away="showPriceModal = false" class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-8 border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Update Price</h3>
                    <form action="{{ route('management.rooms.update-price', $room->id) }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Current Price</label>
                                <input type="text" value="{{ number_format($room->price, 2) }} ETB" disabled class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-500">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">New Price (ETB)</label>
                                <input type="number" step="0.01" name="price" required autofocus class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Reason for Change</label>
                                <input type="text" name="reason" placeholder="e.g. Seasonal adjustment" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div class="flex space-x-3 pt-4">
                                <button type="button" @click="showPriceModal = false" class="flex-1 px-4 py-3 text-sm font-bold text-gray-500 hover:bg-gray-50 rounded-xl">Cancel</button>
                                <button type="submit" class="flex-1 px-4 py-3 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        {{-- STATUS CHANGE MODAL --}}
        <template x-teleport="body">
            <div x-show="showStatusModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm">
                <div @click.away="showStatusModal = false" class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-8 border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Update Status</h3>
                    <form action="{{ route('management.rooms.update-status', $room->id) }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Current Status</label>
                                <div class="px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-500 font-bold uppercase">{{ $room->status->value }}</div>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">New Status</label>
                                <select name="status" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                    <option value="" disabled selected>-- Select New Status --</option>
                                    @foreach($statuses as $status)
                                        @if($status->value !== $room->status->value)
                                            <option value="{{ $status->value }}">{{ $status->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Reason</label>
                                <input type="text" name="reason" placeholder="e.g. Cleaning completed" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div class="flex space-x-3 pt-4">
                                <button type="button" @click="showStatusModal = false" class="flex-1 px-4 py-3 text-sm font-bold text-gray-500 hover:bg-gray-50 rounded-xl">Cancel</button>
                                <button type="submit" class="flex-1 px-4 py-3 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all">Change</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>

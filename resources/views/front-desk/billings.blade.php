<x-app-layout>
    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-800">Invoices & Billing</h1>
                <p class="text-sm text-gray-500">Track guest payments and pending balances.</p>
            </div>

            {{-- Search Bar --}}
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-6">
                <form action="{{ route('front-desk.billings') }}" method="GET" class="flex gap-2">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Search Room #, Guest, Email or Phone..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    </div>
                    <button type="submit" class="bg-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-black transition">
                        Search
                    </button>
                </form>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-400 font-bold uppercase text-[10px] tracking-widest border-b border-gray-50">
                            <tr>
                                <th class="px-6 py-4 w-16 text-center">#</th>
                                <th class="px-6 py-4">Guest & Room</th>
                                <th class="px-6 py-4">Total Amount</th>
                                <th class="px-6 py-4">Created Date</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($billings as $bill)
                                <tr class="hover:bg-indigo-50/50 transition cursor-pointer group"
                                    onclick="window.location='{{ route('front-desk.billing-details', ['id' => $bill->id]) }}'">

                                    <td class="px-6 py-4 text-center font-medium text-gray-400">
                                        {{ ($billings->currentPage() - 1) * $billings->perPage() + $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-800">
                                            {{ $bill->bookingData->guest->first_name ?? 'N/A' }} {{ $bill->bookingData->guest->last_name ?? '' }}
                                        </div>
                                        <div class="text-[10px] font-black text-indigo-600 uppercase tracking-tighter">
                                            Room: {{ $bill->bookingData->room->name ?? '?' }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900 text-base">
                                            {{ number_format($bill->total_amount, 2) }} ETB
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-gray-500">
                                        <div class="font-medium">{{ $bill->created_at->format('d M, Y') }}</div>
                                        <div class="text-[10px]">{{ $bill->created_at->format('h:i A') }}</div>
                                    </td>

                                    <td class="px-6 py-4">
                                        @php
                                            $badgeClass = match($bill->status) {
                                                \App\Enums\BillingStatus::PENDING => 'bg-amber-50 text-amber-700 border-amber-100',
                                                \App\Enums\BillingStatus::PAID => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                                \App\Enums\BillingStatus::CANCELLED => 'bg-red-50 text-red-700 border-red-100',
                                                default => 'bg-gray-50 text-gray-600 border-gray-100'
                                            };
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $badgeClass }}">
                                            {{ $bill->status->value }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <span class="text-indigo-600 opacity-0 group-hover:opacity-100 transition-all font-bold text-xs">
                                            View Details →
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-20 text-center text-gray-400 italic">
                                        No billing records found matching your search.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-6 bg-gray-50/50 border-t border-gray-50">
                    {{ $billings->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="py-12 px-4 sm:px-6 lg:px-8 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto space-y-8">

            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Today's Pulse</h2>
                    <span class="text-xs font-black uppercase tracking-widest text-gray-400">
                        {{ now()->format('D, d M Y') }}</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Row Item: Check-ins --}}
                    <div class="flex items-center p-4 bg-indigo-50 rounded-2xl border border-indigo-100/50">
                        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm mr-4 text-xl">🛎️</div>
                        <div>
                            <p class="text-[10px] font-black uppercase text-indigo-400 tracking-tighter">Check-ins</p>
                            <p class="text-2xl font-bold text-indigo-900">{{ $todayCheckIns ?? 0 }}</p>
                        </div>
                    </div>
                    {{-- Row Item: Check-outs --}}
                    <div class="flex items-center p-4 bg-rose-50 rounded-2xl border border-rose-100/50">
                        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm mr-4 text-xl">🔑</div>
                        <div>
                            <p class="text-[10px] font-black uppercase text-rose-400 tracking-tighter">Check-outs</p>
                            <p class="text-2xl font-bold text-rose-900">{{ $todayCheckOuts ?? 0 }}</p>
                        </div>
                    </div>
                    {{-- Row Item: New Reservations --}}
                    <div class="flex items-center p-4 bg-emerald-50 rounded-2xl border border-emerald-100/50">
                        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm mr-4 text-xl">📝</div>
                        <div>
                            <p class="text-[10px] font-black uppercase text-emerald-400 tracking-tighter">New Bookings</p>
                            <p class="text-2xl font-bold text-emerald-900">{{ $todayReservations ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main Grid: 3nd Row --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Card 1: Booking Summary --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-700">Booking Info</h3>
                        <button class="text-gray-400">•••</button>
                    </div>
                    <div class="space-y-3">
                        <x-stat-row label="Active Bookings" value="{{ $activeBookings }}" color="bg-purple-50" icon="📦" text="text-purple-700" />
                        <x-stat-row label="Checked Out" value="{{ $checkedOutCount }}" color="bg-sky-50" icon="💳" text="text-sky-700" />
                        <x-stat-row label="Cancelled" value="{{ $cancelledCount }}" color="bg-amber-50" icon="💳" text="text-amber-700" />
                        <x-stat-row label="Total History" value="{{ $totalBookings }}" color="bg-sky-50" icon="💳" text="text-sky-700" />
                    </div>
                </div>

                {{-- Card 2: Money Flow --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-700">Money Flow</h3>
                        <button class="text-gray-400">•••</button>
                    </div>
                    <div class="space-y-3">
                        <x-stat-row label="Total Receivable" value="{{ number_format($totalReceivable) }} ETB" color="bg-purple-50" icon="📦" text="text-purple-700" />
                        <x-stat-row label="Total Collected" value="{{ number_format($totalPaid) }} ETB" color="bg-sky-50" icon="💳" text="text-sky-700" />
                        <x-stat-row label="Total Due" value="{{ number_format($totalDue) }} ETB" color="bg-amber-50" icon="🏷️" text="text-amber-700" />
                        <x-stat-row label="Today's Cash" value="{{ number_format($todayIncome) }} ETB" color="bg-sky-50" icon="💳" text="text-sky-700" />
                    </div>
                </div>

                {{-- Card 3: Upcoming Reservations --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-700">Future Outlook</h3>
                        <button class="text-gray-400">•••</button>
                    </div>
                    <div class="space-y-3">
                        <x-stat-row label="Tomorrow" value="{{ $tomorrowArrivals }}" color="bg-indigo-50" icon="📅" text="text-indigo-700" />
                        <x-stat-row label="This Week" value="{{ $weeklyArrivals }}" color="bg-emerald-50" icon="🌟" text="text-emerald-700" />
                        <x-stat-row label="Pending Deposits" value="{{ $pendingDeposits }}" color="bg-rose-50" icon="⚠️" text="text-rose-700" />
                        <x-stat-row label="Total Reserved" value="{{ $totalReserved }}" color="bg-blue-50" icon="📑" text="text-blue-700" />
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

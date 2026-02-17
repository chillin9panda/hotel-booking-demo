<x-app-layout>
    <div x-data="{ reportModal: false }" class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Header with Report Button --}}
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">CEO Dashboard</h1>
                <button @click="reportModal = true" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-xl font-bold shadow-lg transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Generate Report
                </button>
            </div>

            {{-- Stat Cards --}}
            <div class="grid grid-cols-1 gap-4">
                <div class="bg-blue-50 p-6 rounded-3xl border border-blue-100 flex justify-between items-center">
                    <div>
                        <p class="text-blue-600 text-xs font-black uppercase tracking-widest">This Month's Bookings</p>
                        <h2 class="text-3xl font-bold text-blue-900">{{ $stats['monthly_bookings'] }}</h2>
                    </div>
                    <div class="bg-blue-200/50 p-3 rounded-2xl">📅</div>
                </div>

                <div class="bg-emerald-50 p-6 rounded-3xl border border-emerald-100 flex justify-between items-center">
                    <div>
                        <p class="text-emerald-600 text-xs font-black uppercase tracking-widest">Active Bookings (Checked-In)</p>
                        <h2 class="text-3xl font-bold text-emerald-900">{{ $stats['active_bookings'] }}</h2>
                    </div>
                    <div class="bg-emerald-200/50 p-3 rounded-2xl">🏨</div>
                </div>

                <div class="bg-amber-50 p-6 rounded-3xl border border-amber-100 flex justify-between items-center">
                    <div>
                        <p class="text-amber-600 text-xs font-black uppercase tracking-widest">This Month's Income</p>
                        <h2 class="text-3xl font-bold text-amber-900">{{ number_format($stats['monthly_income'], 2) }} <span class="text-sm">ETB</span></h2>
                    </div>
                    <div class="bg-amber-200/50 p-3 rounded-2xl">💰</div>
                </div>
            </div>

            {{-- Report Modal --}}
            <div x-show="reportModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
                <div @click.away="reportModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8">
                    <h3 class="text-xl font-bold mb-4">Export Financial Report</h3>
                    <form action="{{ route('ceo.report.export') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-400">From Date</label>
                                <input type="date" name="from_date" required class="w-full rounded-xl border-gray-200 mt-1">
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-400">To Date</label>
                                <input type="date" name="to_date" required class="w-full rounded-xl border-gray-200 mt-1">
                            </div>
                        </div>
                        <div class="pt-4 flex flex-col gap-2">
                            <button type="submit" @click="setTimeout(() => reportModal = false, 1000)" class="w-full py-4 bg-indigo-600 text-white font-black uppercase rounded-2xl hover:bg-indigo-700 transition">Download Excel</button>
                            <button type="button" @click="reportModal = false" class="py-2 text-gray-400 font-bold text-sm">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

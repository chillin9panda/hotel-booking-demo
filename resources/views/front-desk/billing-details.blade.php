<x-app-layout>
    <div x-data="{
        showMenu: false,
showModal: {{ $errors->any() ? 'true' : 'false' }},
selectedBill: {{ $billing->toJson() }},
payAmount: {{ old('amount', 0) }},
    payMethod: '{{ old('method', 'Cash') }}',
    selectedBank: null,
        bankSearch: '',
        selectedBank: null,
        banks: @js($bankAccounts),

get filteredBanks() {
    if (this.bankSearch === '') return this.banks;

    return this.banks.filter(b => {
        const s = this.bankSearch.toLowerCase();
        return b.bank_name.toLowerCase().includes(s) ||
               b.account_number.includes(s) ||
               b.name.toLowerCase().includes(s) ||
               (b.phone_number && b.phone_number.includes(s)); // Added phone check
    });
}

    }" class="py-12 px-4 sm:px-6 lg:px-8">

        <div class="max-w-7xl mx-auto space-y-8">
            {{-- Header --}}
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Billing Details</h1>
                    <p class="text-sm text-gray-500">
                        Guest: {{ $billing->bookingData->guest->first_name }} {{ $billing->bookingData->guest->last_name }}
                    </p>
                </div>
            </div>

            {{-- Table 1: Billing Info --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                    <h3 class="font-bold text-gray-700">Service Charges</h3>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-[10px] uppercase tracking-widest text-gray-400">
                        <tr>
                            <th class="px-6 py-4">Reason</th>
                            <th class="px-6 py-4 text-right">Total(ETB)</th>
                            <th class="px-6 py-4 text-right">Paid(ETB)</th>
                            <th class="px-6 py-4 text-right">Pending(ETB)</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Row is clickable to trigger Alpine menu --}}
                        <tr @click="selectedBill = {{ json_encode($billing) }}; showMenu = true"
                            class="hover:bg-indigo-50/50 cursor-pointer transition">
                            <td class="px-6 py-4 font-bold text-gray-800">{{ $billing->reason }}</td>
                            <td class="px-6 py-4 text-right font-medium">{{ number_format($billing->total_amount, 2) }}</td>
                            <td class="px-6 py-4 text-right text-emerald-600 font-bold">
                                {{ number_format($billing->paid_amount, 2) }}</td>
                            <td class="px-6 py-4 text-right text-red-600 font-bold">
                                {{ number_format($billing->pending_amount, 2) }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase border
                                    {{ $billing->status->value === 'Paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-amber-50 text-amber-700 border-amber-100' }}">
                                    {{ $billing->status->value }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Table 2: Payment History --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                    <h3 class="font-bold text-gray-700">Payment History</h3>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-[10px] uppercase tracking-widest text-gray-400">
                        <tr>
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">Method</th>
                            <th class="px-6 py-4">Amount(ETB)</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Receiver</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($billing->bookingPayment as $payment)
                            <tr class="hover:bg-gray-50 cursor-pointer"
                                @click="if('{{ $payment->method }}' === 'Bank') { alert('Bank Receipt View Coming Soon') }">
                                <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-bold">{{ $payment->method }}</td>
                            <td class="px-6 py-4 text-emerald-600 font-bold">
                                {{ number_format($payment->amount, 2) }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $payment->created_at->format('d M, Y H:i') }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                @if($payment->addedBy)
                                    <span class="font-medium">
                                        {{ $payment->addedBy->first_name }} {{ $payment->addedBy->last_name }}</td>
                                    </span>
                                @else
                                    <span class="text-gray-400 italic text-xs">N/A</span>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-400 italic">No payments recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Action Menu --}}
        <div x-show="showMenu" x-cloak class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/20 backdrop-blur-sm" @click.self="showMenu = false">
            <div class="bg-white rounded-3xl shadow-xl w-full max-w-sm overflow-hidden">
                <template x-if="selectedBill">
                    <div class="p-6 space-y-3">
                        <a :href="'/front-desk/booking?id=' + selectedBill.booking" class="block w-full p-4 text-center font-bold bg-gray-50 rounded-2xl hover:bg-gray-100 transition">Go to Booking</a>

<a :href="'/front-desk/guest?id=' + (selectedBill.booking_data?.guest_id || selectedBill.booking_data?.guest?.id)"
   class="block w-full p-4 text-center font-bold bg-gray-50 rounded-2xl hover:bg-gray-100 transition">
   Go to Guest
</a>
                        <template x-if="selectedBill.status !== 'Paid'">
                            <button @click="showModal = true; showMenu = false; payAmount = selectedBill.pending_amount" class="w-full p-4 text-center font-bold bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 transition">Pay Bill</button>
                        </template>

                        <button @click="showMenu = false" class="w-full p-2 text-xs text-gray-400 font-bold uppercase tracking-widest">Cancel</button>
                    </div>
                </template>
            </div>
        </div>

        {{-- Payment Modal --}}
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <template x-if="selectedBill">
                <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8" @click.outside="showModal = false">
                    <h2 class="text-xl font-bold mb-6">Process Payment</h2>
                    <form action="{{ route('front-desk.payment.store') }}" method="POST" class="space-y-4">
                        @csrf


@if ($errors->any())
        <div class="p-4 mb-4 bg-red-50 border-l-4 border-red-500 rounded-xl">
            <div class="flex items-center mb-1">
                <svg class="w-4 h-4 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <span class="text-xs font-black uppercase text-red-700 tracking-widest">Payment Errors</span>
            </div>
            <ul class="list-disc list-inside text-[11px] text-red-600 font-medium space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


                        <input type="hidden" name="billing_id" :value="selectedBill.id">

                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-400">Amount to Pay</label>
                            <input type="number" step="0.01" name="amount" x-model="payAmount" :max="selectedBill.pending_amount"
                                class="w-full rounded-xl border-gray-200 focus:ring-indigo-500 font-bold text-lg">
                            <p class="text-[10px] text-gray-400 mt-1">Max pending: <span x-text="selectedBill.pending_amount"></span></p>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-400">Method</label>
                            <select name="method" x-model="payMethod" class="w-full rounded-xl border-gray-200">
                                @foreach(\App\Enums\PaymentMethod::cases() as $method)
                                    <option value="{{ $method->value }}">{{ $method->value }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div x-show="payMethod === 'Bank'" x-transition class="space-y-4">

<div class="relative" x-data="{ open: false }">
    <label class="text-[10px] font-black uppercase text-gray-400">Select Bank Account</label>

    <div class="relative">
        <input type="text"
               x-model="bankSearch"
               @click="open = true"
               @input="open = true"
               @click.away="open = false"
               placeholder="Search Bank or Account #..."
               class="w-full rounded-xl border-gray-200 focus:ring-indigo-500 font-medium text-sm pr-10">

        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>
    </div>

    <input type="hidden" name="account_id" :value="selectedBank?.id">

    <div x-show="open"
         x-transition
         class="absolute z-50 w-full mt-1 max-h-48 overflow-y-auto border border-gray-100 rounded-xl bg-white shadow-xl">

        <template x-for="bank in filteredBanks" :key="bank.id">
            <div @click="selectedBank = bank; bankSearch = bank.bank_name; open = false"
                 :class="selectedBank?.id === bank.id ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-50 text-gray-700'"
                 class="p-3 text-xs cursor-pointer border-b border-gray-50 last:border-0 transition-colors">

                <div class="flex justify-between items-center">
                    <div>
                        <div class="font-black uppercase tracking-tight" x-text="bank.bank_name"></div>
                        <div class="opacity-70 text-[10px]" x-text="bank.account_number"></div>
                    </div>
                    <div class="text-[9px] px-2 py-0.5 rounded bg-black/5 font-bold" x-text="bank.name"></div>
                </div>
            </div>
        </template>

        <div x-show="filteredBanks.length === 0" class="p-4 text-center text-gray-400 text-xs italic">
            No accounts found...
        </div>
    </div>
</div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-400">Transaction ID</label>
                                <input type="text" name="transaction_id" class="w-full rounded-xl border-gray-200" placeholder="e.g. TRN-123456">
                            </div>
                        </div>

                        <div class="pt-4 flex flex-col gap-2">
                            <button type="submit" class="w-full py-4 bg-gray-900 text-white font-black uppercase rounded-2xl hover:bg-black transition">Confirm Payment</button>
                            <button type="button" @click="showModal = false" class="text-sm font-bold text-gray-400 py-2">Close</button>
                        </div>
                    </form>
                </div>
            </template>
        </div>
    </div>
</x-app-layout>

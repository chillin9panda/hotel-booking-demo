<x-app-layout>
    <div x-data="{ openModal: false }" class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Create New Booking</h2>

                <form action="{{ route('front-desk.booking-store') }}" method="POST" class="space-y-6">
                    @csrf
{{-- Guest Selection --}}
<div class="mb-4">
    <div class="flex justify-between items-center mb-1">
        <label class="block text-sm font-bold text-gray-700">Select Guest <span class="text-red-500">*</span></label>
        <button type="button" @click="openModal = true" class="text-indigo-600 text-[11px] font-black uppercase hover:underline">+ Add New Guest</button>
    </div>

    <div wire:ignore>
        <select x-init="new TomSelect($el, {
                    create: false,
                    placeholder: 'Search guest name or phone...',
                    controlInput: '<input class=\'focus:ring-0 border-none\'>'
                })"
                name="guest_id"
                class="w-full rounded-xl" required>
            <option value=""></option>
            @foreach($guests as $guest)
                <option value="{{ $guest->id }}">
                    {{ $guest->first_name }} {{ $guest->last_name }} ({{ $guest->phone_number }})
                </option>
            @endforeach
        </select>
    </div>
</div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Check In --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Check-in Date</label>
                            <input type="date" name="check_in_date" min="{{ date('Y-m-d') }}" required
                                   class="w-full rounded-xl border-gray-300 shadow-sm">
                        </div>
                        {{-- Check Out --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Check-out Date</label>
                            <input type="date" name="check_out_date" required
                                   class="w-full rounded-xl border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


{{-- Room Selection --}}
<div class="mb-4">
    <label class="block text-sm font-bold text-gray-700 mb-1">Select Room <span class="text-red-500">*</span></label>
    <div wire:ignore>
        <select x-init="new TomSelect($el, {
                    create: false,
                    placeholder: 'Search room number or type...'
                })"
                name="room_id"
                class="w-full rounded-xl" required>
            <option value=""></option>
            @foreach($rooms as $room)
                <option value="{{ $room->id }}">
                    {{ $room->name }} - {{ $room->roomType->name }} ({{ number_format($room->price) }} ETB)
                </option>
            @endforeach
        </select>
    </div>
</div>

                       {{-- Status --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Initial Status</label>
                            <select name="status" required class="w-full rounded-xl border-gray-300 shadow-sm">
                                <option value="Reserved">Reserved</option>
                                <option value="Checked-In">Checked-In</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Adults</label>
                            <input type="number" name="adults" min="1" value="1" required class="w-full rounded-xl border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Children</label>
                            <input type="number" name="children" min="0" value="0" class="w-full rounded-xl border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition">Confirm Booking</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Add Guest Modal --}}
        <div x-show="openModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="openModal = false"></div>

                <div class="bg-white rounded-3xl overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full p-8 z-50">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Add New Guest</h3>
                    <form action="{{ route('front-desk.guest.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="first_name" placeholder="First Name" required class="rounded-xl border-gray-300">
                            <input type="text" name="last_name" placeholder="Last Name" required class="rounded-xl border-gray-300">
                        </div>
                        <input type="text" name="phone_number" placeholder="Phone Number" required class="w-full rounded-xl border-gray-300">
                        <input type="email" name="email" placeholder="Email (Optional)" class="w-full rounded-xl border-gray-300">
                        <input type="text" name="id_number" placeholder="ID/Passport Number" required class="w-full rounded-xl border-gray-300">

                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Upload ID Documents</label>
                            <input type="file" name="documents[]" multiple class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button type="submit" class="flex-1 bg-indigo-600 text-white py-2 rounded-xl font-bold">Save Guest</button>
                            <button type="button" @click="openModal = false" class="flex-1 bg-gray-100 text-gray-700 py-2 rounded-xl font-bold">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

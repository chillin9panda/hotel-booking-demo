<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Add New Hotel') }}
            </h2>
            <a href="{{ route('system.hotels') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                &larr; Back to Directory
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md border border-gray-200 rounded-2xl overflow-hidden p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('system.hotels.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Hotel Name --}}
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Hotel Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
                        </div>

                        {{-- Phone Number --}}
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Phone Number</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number') }}" required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
                        </div>

                        {{-- Email Address --}}
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
                        </div>

                        {{-- Status Dropdown --}}
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">
                                Initial Status
                            </label>
                                <select name="status" required
                                    class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
                                    <option
                                    value=""
                                    disabled
                                    {{ old('status') === null ? 'selected' : '' }}>
                                            ---- Select Status -----
                                    </option>
                                    @foreach(\App\Enums\HotelStatus::cases() as $status)
                                        <option
                                        value="{{ $status->value }}"
                                        {{ old('status') == $status->value ? 'selected' : '' }}>
                                            {{ $status->value }}
                                        </option>
                                    @endforeach
                                </select>
                       </div>

                        {{-- Full Address --}}
                        <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Physical Address</label>
                            <textarea name="address" rows="3" required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit"
                                style="background-color: #4f46e5;"
                                class="px-8 py-3 rounded-xl font-bold text-white shadow-lg hover:bg-indigo-700 transform hover:-translate-y-0.5 transition-all">
                            Register Hotel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Create New User') }}
            </h2>
            <a href="{{ route('system.users') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                &larr; Back to Users
            </a>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ roleId: '', roleName: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md border border-gray-200 rounded-2xl p-8">

                <form action="{{ route('system.users.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- First Name --}}
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
                        </div>

                        {{-- Last Name --}}
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
                        </div>

                        {{-- Email --}}
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
                        </div>

                        {{-- Phone --}}
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Phone Number</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number') }}" required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
                        </div>

                        {{-- Searchable Role Selection --}}
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Assign Role</label>
                            <select name="role_id" required
                                x-init="new TomSelect($el, {
                                    create: false,
                                    onChange: function(val) {
                                        roleId = val;
                                        roleName = this.options[val] ? this.options[val].text : '';
                                    }
                                })"
                                class="block w-full">
                                <option value="">--- Select Role ---</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Conditional Searchable Hotel Selection --}}
                        <template x-if="roleName !== 'Super Admin' && roleName !== 'Sub Admin' && roleName !== ''">
                            <div class="space-y-2" x-transition>
                                <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Assign Hotel</label>
                                <select name="hotel_id" required
                                    x-init="setTimeout(() => { new TomSelect($el, { create: false }) }, 10)"
                                    class="block w-full">
                                    <option value="">--- Select Hotel ---</option>
                                    @foreach($hotels as $hotel)
                                        <option value="{{ $hotel->id }}">{{ $hotel->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </template>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit"
                            class="px-8 py-3 bg-indigo-600 rounded-xl font-bold text-white shadow-lg hover:bg-indigo-700 transform hover:-translate-y-0.5 transition-all">
                            Create User Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

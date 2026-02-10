<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Users Directory') }}
            </h2>
            <a href="{{ route('system.users.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-lg transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add User
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="mb-6 w-full flex justify-center">
            <div class="relative w-full group">
                <input type="text"
                       placeholder="Search by name, phone number, email . . ."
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
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-widest">Full Name</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-widest">Email Address</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-widest">Assigned Hotel</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-widest">System Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($users as $index => $user)
                                <tr onclick="window.location='{{ route('system.users.show',['id'=> $user->id]) }}'"
                                    class="group cursor-pointer hover:bg-indigo-50/30 transition-all">

                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-400 font-medium">
                                        {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm font-bold text-gray-900">
                                            {{ $user->first_name }} {{ $user->last_name }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600">
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($user->hotel)
                                            <span class="text-sm font-medium text-indigo-600 bg-indigo-50 px-3 py-1 rounded-lg">
                                                {{ $user->hotel->name }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400 italic">No Hotel Assigned</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center rounded-md px-3 py-1 text-xs font-bold ring-1 ring-inset {{ $user->is_system_active ? 'bg-green-100 text-green-700 ring-green-600/20' : 'bg-red-100 text-red-700 ring-red-600/20' }}">
                                            {{ $user->is_system_active ? 'ACTIVE' : 'INACTIVE' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic font-medium">
                                        No users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($users->hasPages())
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

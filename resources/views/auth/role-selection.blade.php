<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div class="w-full sm:max-w-2xl mt-6 px-6 py-8 bg-white shadow-md overflow-hidden sm:rounded-2xl border border-gray-200">

            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Welcome, {{ Auth::user()->first_name }}</h2>
                <p class="text-sm text-gray-500 mt-2">Multiple roles detected. Please select a workspace to continue.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($activeRoles as $assigned)
                    @php
                        // Determine redirect based on role name
                        $targetRoute = match ($assigned->role->name) {
                            'Super Admin', 'Sub Admin' => route('system.dashboard'),
                            'Receptionist', 'Cashier'  => route('front-desk.dashboard'),
                            'Admin'                    => route('administration.dashboard'),
                            'Manager'                  => route('management.dashboard'),
                            'CEO'                      => route('ceo.dashboard'),
                            default                    => route('dashboard'),
                        };
                    @endphp

                    <a href="{{ $targetRoute }}"
                       class="group relative flex flex-col p-5 bg-white border-2 border-gray-100 rounded-xl hover:border-indigo-500 hover:shadow-lg transition-all duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="p-2 bg-indigo-50 text-indigo-600 rounded-lg group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400 group-hover:text-indigo-400">Entry</span>
                        </div>

                        <h3 class="font-bold text-gray-900 group-hover:text-indigo-600">{{ $assigned->role->name }}</h3>

                        <p class="text-xs text-gray-500 mt-1">
                            @if($assigned->hotel)
                                <span class="font-medium text-gray-700">{{ $assigned->hotel->name }}</span>
                            @else
                                <span class="italic text-indigo-400">System-wide Access</span>
                            @endif
                        </p>

                        <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-gray-500 hover:text-red-600 transition">
                        Cancel and Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>

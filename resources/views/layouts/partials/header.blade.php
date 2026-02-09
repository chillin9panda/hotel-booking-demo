<nav class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <div class="flex items-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-red-600 flex items-center text-sm font-semibold transition">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Back to Login
                    </button>
                </form>
            </div>

    <div class="flex items-center space-x-2">
        <div class="text-right hidden sm:block">
            <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">User Account</p>
            <p class="text-sm font-medium text-gray-700">
                {{ Auth::user()->first_name }} {{ substr(Auth::user()->last_name, 0, 1) }}.
            </p>
        </div>
        <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
            {{ substr(Auth::user()->first_name, 0, 1) }}
        </div>
    </div>

    </div>
</nav>

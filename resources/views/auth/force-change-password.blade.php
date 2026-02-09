<x-guest-layout>
    <div class="w-full flex flex-col bg-gray-100">

        <div class="w-full bg-white border-b border-gray-200">
            @include('layouts.partials.header')
        </div>

        <div class="flex-none flex flex-col items-center pt-12 sm:pt-16 px-4 pb-12">

            <div class="w-full sm:max-w-md mt-12 bg-white shadow-lg rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6">
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Change Password</h2>
                        <p class="text-sm text-gray-600 mt-1">
                            Set a new password to access your account.
                        </p>
                    </div>

            {{-- Global Error Alert --}}
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                    <p class="font-bold">Please fix the following:</p>
                    <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                    </ul>
                </div>
            @endif

                    <form method="POST" action="{{ route('password.update.forced') }} >
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <div>
                                <x-input-label for="password" value="New Password" />
                                <x-text-input id="password" name="password" type="password" class="block mt-1 w-full" required />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation" value="Confirm Password" />
                                <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="block mt-1 w-full" required />
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-primary-button class="w-full justify-center">
                                Update & Continue
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-guest-layout>

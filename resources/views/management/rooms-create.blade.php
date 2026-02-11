<x-app-layout>
    <style>
        .ts-control {
            border-radius: 0.75rem !important;
            padding: 0.75rem 1rem !important;
            border-color: #d1d5db !important;
            font-size: 0.875rem !important;
        }
        .ts-wrapper.focus .ts-control {
            ring: 2px !important;
            border-color: #6366f1 !important;
            outline: none !important;
        }
        .ts-dropdown {
            border-radius: 0.75rem !important;
            margin-top: 5px !important;
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1) !important;
            border: 1px solid #f3f4f6 !important;
        }
        .no-results {
            padding: 8px 12px;
            color: #9ca3af;
            font-style: italic;
            font-size: 0.875rem;
        }
        [x-cloak] {
            display: none !important;
        }
    </style>

    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">Create New Room</h2>
    </x-slot>

    <div class="py-12" x-data="roomManager()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center shadow-sm">
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white shadow-md border border-gray-200 rounded-2xl p-8">
                <form action="{{ route('management.rooms.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Room Name/Number</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                placeholder="eg. 404"
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 text-sm shadow-sm">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Initial Status</label>
                            <select name="status" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 shadow-sm bg-white">
                                <option value="" disabled selected>-- Select Room Status --</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status->value }}">{{ $status->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label
                                class="text-xs font-bold text-gray-500 uppercase tracking-widest">
                                Price (ETB)
                            </label>
                            <div class="relative">
                                <input type="number" step="0.01" name="price" value="{{ old('price') }}"
                                    placeholder="0.00" required
                                    class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 text-sm shadow-sm">
                                <span
                                    class="absolute right-4 top-3.5 text-gray-400 text-[10px] font-bold">
                                    ETB
                                </span>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Room Type</label>
                                <button
                                    type="button" @click="showModal = true"
                                    class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition">
                                    + New Type
                                </button>
                            </div>
                            <select id="type_select" name="type_id" required></select>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-gray-100 flex justify-end">
                        <button
                            type="submit"
                            class="px-10 py-3 bg-indigo-600 rounded-xl font-bold text-white shadow-lg hover:bg-indigo-700 transition-all">
                            Create Room
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal --}}
        <template x-teleport="body">
            <div x-show="showModal" x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm">
                <div @click.away="showModal = false" class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">New Room Type</h3>
                    <form action="{{ route('management.room-types.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            @error('name')
                                <div
                                class="p-3 rounded-lg bg-red-50 text-red-600 text-xs font-semibold border border-red-100 italic">
                                    {{ $message }}
                                </div>
                            @enderror

                            <input type="text" name="name" placeholder="e.g. Presidential Suite" required
                                class="block w-full px-4 py-3
                                border @error('name') border-red-300
                                @else border-gray-300
                                @enderror rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">

                            <div class="flex space-x-3 pt-2">
                                <button type="button" @click="showModal = false" class="flex-1 px-4 py-3 text-sm font-bold text-gray-500 hover:bg-gray-50 rounded-xl">Cancel</button>
                                <button type="submit" class="flex-1 px-4 py-3 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    </div>

    <script>
        function roomManager() {
            return {
                showModal: @json($errors->has('name')),
                init() {
                    new TomSelect('#type_select', {
                        valueField: 'id',
                        labelField: 'name',
                        searchField: 'name',
                        placeholder: '-- Select Room Type --',
                        options: @json($roomTypes),
                        render: {
                            no_results: function(data, escape) {
                                return '<div class="no-results">No room types available</div>';
                            }
                        }
                    });
                }
            }
        }
    </script>
</x-app-layout>

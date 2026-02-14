<x-app-layout>
    <div x-data="{
        imgModal: false,
        imgSrc: '',
        openPreview(src) {
            this.imgSrc = src;
            this.imgModal = true;
        }
    }" class="py-12 px-4 sm:px-6 lg:px-8">

        <div class="max-w-6xl mx-auto">

            {{-- Navigation Header --}}
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-4">
                    <a href="{{ route('front-desk.guests') }}" class="p-2 bg-white rounded-xl border border-gray-200 hover:bg-gray-50 transition shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Guest Profile</h1>
                        <p class="text-sm text-gray-500 font-medium">System ID: #{{ $guest->id }}</p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                        Upload Documents
                    </button>
                </div>
            </div>

{{-- Top Section: Guest Information Grid --}}
<div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden mb-8">
    {{-- Subtle Design Element --}}
    <div class="absolute top-0 right-0 h-32 w-32 bg-indigo-50 rounded-full -mr-16 -mt-16 opacity-50"></div>

    <h3 class="text-lg font-bold text-gray-800 mb-6 relative">Basic Information</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12 relative">

        {{-- Full Name --}}
        <div class="flex items-center gap-4">
            <div class="p-2.5 bg-indigo-50 rounded-xl text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div>
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-0.5">Full Name</label>
                <p class="text-gray-800 font-bold text-lg leading-tight">{{ $guest->first_name }} {{ $guest->last_name }}</p>
            </div>
        </div>

        {{-- ID Number --}}
        <div class="flex items-center gap-4">
            <div class="p-2.5 bg-gray-50 rounded-xl text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-4 0h4" />
                </svg>
            </div>
            <div>
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-0.5">ID Number</label>
                <p class="text-gray-800 font-bold">{{ $guest->id_number }}</p>
            </div>
        </div>

        {{-- Phone --}}
        <div class="flex items-center gap-4">
            <div class="p-2.5 bg-gray-50 rounded-xl text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
            </div>
            <div>
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-0.5">Phone Number</label>
                <p class="text-gray-800 font-bold">{{ $guest->phone_number }}</p>
            </div>
        </div>

        {{-- Email --}}
        <div class="flex items-center gap-4">
            <div class="p-2.5 bg-gray-50 rounded-xl text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-0.5">Email Address</label>
                <p class="text-gray-800 font-bold">{{ $guest->email ?? 'N/A' }}</p>
            </div>
        </div>

        {{-- Creator --}}
        <div class="flex items-center gap-4">
            <div class="p-2.5 bg-gray-50 rounded-xl text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-0.5">Registred By</label>
                <p class="text-gray-800 font-bold text-sm">{{ $guest->addedBy->first_name }} {{ $guest->addedBy->first_name }}</p>
            </div>
        </div>

    </div>
</div>








                {{-- Right Content: Documents Gallery --}}
                <div class="lg:col-span-8 space-y-6">
                    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm min-h-[500px]">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-lg font-bold text-gray-800">Uploaded Documents</h3>
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-[10px] font-black rounded-lg uppercase tracking-wider">
                                {{ $guest->documents->count() }} Attached Files
                            </span>
                        </div>

                        @if($guest->documents->count() > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
                                @foreach($guest->documents as $doc)
                                    <div class="space-y-2">
                                        <div class="group relative cursor-pointer overflow-hidden rounded-2xl border border-gray-200 aspect-[4/3] bg-gray-50 shadow-sm"
                                             @click="openPreview('{{ Storage::url($doc->path) }}')">

                                            <img src="{{ Storage::url($doc->path) }}"
                                                 alt="{{ $doc->name }}"
                                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-110">

                                            {{-- Hover State --}}
                                            <div class="absolute inset-0 bg-indigo-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                                <div class="bg-white/20 p-3 rounded-full backdrop-blur-md">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-tight px-1 truncate">
                                            {{ $doc->name ?? 'Identity Document' }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-20 border-2 border-dashed border-gray-100 rounded-3xl bg-gray-50/30">
                                <div class="p-5 bg-white rounded-2xl shadow-sm mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <p class="text-gray-400 font-bold text-sm uppercase tracking-widest">No Documents Found</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Lightbox Modal --}}
        <div x-show="imgModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[100] flex items-center justify-center bg-black/95 p-6"
             @keydown.escape.window="imgModal = false"
             style="display: none;">

            <button @click="imgModal = false" class="absolute top-8 right-8 text-white/50 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <img :src="imgSrc" class="max-w-full max-h-full rounded-xl shadow-2xl border border-white/10">
        </div>
    </div>
</x-app-layout>

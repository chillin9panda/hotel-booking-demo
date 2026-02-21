@props(['label', 'value', 'color', 'icon', 'text'])

<div class="{{ $color }} p-4 rounded-2xl flex items-center transition-transform hover:scale-[1.02] duration-200">
    <div class="w-10 h-10 bg-white/60 rounded-lg flex items-center justify-center mr-4 text-lg shadow-sm">
        {{ $icon }}
    </div>
    <div class="flex-1">
        <p class="text-[10px] font-black uppercase tracking-tighter {{ $text }} opacity-70">{{ $label }}</p>
        <p class="text-lg font-bold text-gray-800 leading-none">{{ $value }}</p>
    </div>
</div>

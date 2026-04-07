@props(['active', 'icon'])

<a {{ $attributes }} class="flex items-center gap-3 px-4 py-3 font-bold rounded-xl transition-all group {{ $active ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-text-light hover:bg-bg-soft hover:text-primary' }}">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $active ? 'text-white' : 'text-text-light group-hover:text-primary transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}" />
    </svg>
    {{ $slot }}
</a>

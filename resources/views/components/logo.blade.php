@props(['light' => false, 'size' => 'text-xl'])
<span {{ $attributes->merge(['class' => "inline-flex items-center gap-2.5 {$size} font-bold tracking-tight"]) }}>
    <svg viewBox="0 0 40 40" class="size-[1.7em] shrink-0" aria-hidden="true">
        <rect width="40" height="40" rx="11" fill="{{ $light ? '#fff' : '#1455b8' }}" />
        <path d="M9 14.5A3.5 3.5 0 0 1 12.5 11H26a2 2 0 0 1 2 2v2H12.5" fill="none" stroke="{{ $light ? '#1455b8' : '#fff' }}" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M9 14.5V26a3 3 0 0 0 3 3h16a3 3 0 0 0 3-3v-8a3 3 0 0 0-3-3H12" fill="none" stroke="{{ $light ? '#1455b8' : '#fff' }}" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
        <circle cx="25.5" cy="22" r="2.4" fill="{{ $light ? '#2f80ed' : '#7fb2ff' }}" />
    </svg>
    <span class="{{ $light ? 'text-white' : 'text-accent' }}">Dompet<span class="{{ $light ? 'text-brand-300' : 'text-brand-500' }}">Ku</span></span>
</span>

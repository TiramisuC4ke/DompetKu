@props(['month', 'route', 'next' => true])
<nav class="flex items-center justify-between gap-1 rounded-xl border border-brand-100 bg-surface p-0.5 sm:w-64" aria-label="Pilih bulan">
    <a class="icon-btn size-10" href="{{ route($route, ['bulan' => $month->subMonth()->format('Y-m')]) }}" aria-label="Bulan sebelumnya"><x-icon name="chevron-left" /></a>
    <span class="text-sm font-semibold">{{ $month->translatedFormat('F Y') }}</span>
    @if ($next)
        <a class="icon-btn size-10" href="{{ route($route, ['bulan' => $month->addMonth()->format('Y-m')]) }}" aria-label="Bulan berikutnya"><x-icon name="chevron-right" /></a>
    @else
        <span class="icon-btn size-10 opacity-30 hover:bg-transparent" aria-hidden="true"><x-icon name="chevron-right" /></span>
    @endif
</nav>

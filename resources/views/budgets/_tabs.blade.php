<nav class="mb-5 grid grid-cols-2 gap-1 rounded-xl bg-brand-100/70 p-1 sm:w-96" aria-label="Budget dan tabungan">
    @foreach (['budgets.index' => 'Atur budget', 'savings.index' => 'Target tabungan'] as $route => $label)
        <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif class="flex min-h-10 items-center justify-center rounded-lg text-sm font-semibold {{ request()->routeIs($route) ? 'bg-raised text-accent shadow-sm' : 'text-muted hover:text-ink' }}">{{ $label }}</a>
    @endforeach
</nav>

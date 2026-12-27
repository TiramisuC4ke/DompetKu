@props(['title', 'subtitle' => null, 'back' => null, 'fab' => true])
@php
    $me = auth()->user();
    $nav = $me->isAdmin()
        ? [['admin.dashboard', 'admin.dashboard', 'layout-dashboard', 'Dashboard'], ['admin.users.index', 'admin.users.*', 'users', 'Pengguna'], ['admin.categories.index', 'admin.categories.*', 'tags', 'Kategori'], ['profile', 'profile', 'user', 'Akun']]
        : [['home', 'home', 'house', 'Beranda'], ['transactions.index', 'transactions.*', 'arrow-left-right', 'Transaksi'], ['budgets.index', ['budgets.*', 'savings.*'], 'wallet', 'Budget'], ['reports.index', 'reports.*', 'chart-pie', 'Laporan'], ['profile', 'profile', 'user', 'Profil']];
    $unread = $me->isAdmin() ? 0 : $me->unreadNotifications()->count();
    $showForm = ! $me->isAdmin() && ! request()->routeIs('transactions.create');
@endphp
<!DOCTYPE html>
<html lang="id" class="[scrollbar-gutter:stable]">
<head>@include('partials.head')</head>
<body>
    <a href="#isi" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-surface focus:p-3">Langsung ke isi</a>
    @include('partials.toast')

    <div class="lg:flex">
        <aside class="sticky top-0 hidden h-dvh w-64 shrink-0 flex-col border-r border-brand-100 bg-surface p-5 lg:flex">
            <a href="{{ route($me->homeRoute()) }}" class="rounded-xl px-2"><x-logo /></a>
            @if ($me->isAdmin())<p class="mt-2 px-2"><span class="badge bg-brand-700 text-white">Panel admin</span></p>@endif
            @if ($showForm)
                <a href="{{ route('transactions.create') }}" data-open="add-transaction" class="btn btn-primary mt-7"><x-icon name="plus" />Tambah transaksi</a>
            @endif
            <nav class="mt-6 grid gap-1" aria-label="Menu utama">
                @foreach ($nav as [$route, $pattern, $icon, $label])
                    @php $active = request()->routeIs($pattern); @endphp
                    <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium {{ $active ? 'bg-brand-50 text-accent' : 'text-muted hover:bg-brand-25 hover:text-ink' }}">
                        <x-icon :name="$icon" />{{ $label }}
                    </a>
                @endforeach
            </nav>
            <div class="mt-auto flex items-center gap-3 border-t border-brand-100 pt-4">
                <x-avatar :user="$me" size="size-10 text-sm" />
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">{{ $me->name }}</p>
                    <p class="truncate text-xs text-muted">{{ $me->isAdmin() ? 'Administrator' : ($me->major ?: $me->email) }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="icon-btn size-10" aria-label="Keluar" title="Keluar"><x-icon name="log-out" /></button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="mx-auto flex max-w-6xl items-center gap-2 px-4 pt-4 sm:px-6 lg:px-8 lg:pt-8">
                @if ($back)
                    <a href="{{ $back }}" class="icon-btn -ml-2" aria-label="Kembali"><x-icon name="chevron-left" class="size-6" /></a>
                @endif
                <div class="min-w-0 flex-1">
                    <h1 class="truncate text-xl font-bold lg:text-2xl">{{ $title }}</h1>
                    @if ($subtitle)<p class="text-sm text-muted">{{ $subtitle }}</p>@endif
                </div>
                <x-theme-toggle class="border border-brand-100 bg-surface" />
                @if (! $me->isAdmin())
                    <a href="{{ route('notifications.index') }}" class="icon-btn relative border border-brand-100 bg-surface" aria-label="Notifikasi{{ $unread ? ", {$unread} belum dibaca" : '' }}">
                        <x-icon name="bell" />
                        @if ($unread)<span class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-bad-fill px-1 text-[11px] font-semibold text-white" aria-hidden="true">{{ min($unread, 9) }}{{ $unread > 9 ? '+' : '' }}</span>@endif
                    </a>
                @endif
            </header>
            <main id="isi" class="mx-auto max-w-6xl px-4 pb-40 pt-5 sm:px-6 lg:px-8 lg:pb-12">{{ $slot }}</main>
        </div>
    </div>

    <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-brand-100 bg-surface pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Menu utama">
        <div class="mx-auto flex max-w-lg">
            @foreach ($nav as [$route, $pattern, $icon, $label])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif class="flex flex-1 flex-col items-center gap-0.5 pb-2 pt-2 text-[11px] font-medium {{ $active ? 'text-accent' : 'text-muted' }}">
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ $active ? 'bg-brand-100' : '' }}"><x-icon :name="$icon" /></span>{{ $label }}
                </a>
            @endforeach
        </div>
    </nav>

    @if ($showForm)
        @if ($fab)
            <a href="{{ route('transactions.create') }}" data-open="add-transaction" aria-label="Tambah transaksi"
                class="fixed bottom-[calc(5.25rem+env(safe-area-inset-bottom))] right-4 z-30 flex size-14 items-center justify-center rounded-2xl bg-brand-700 text-white shadow-lg shadow-brand-700/30 hover:bg-brand-800 lg:hidden"><x-icon name="plus" class="size-7" /></a>
        @endif
        <x-dialog id="add-transaction" title="Tambah transaksi" :open="$errors->getBag('transaction')->any()">
            @include('transactions._form', ['transaction' => null])
        </x-dialog>
    @endif
</body>
</html>

<x-layouts.app :title="'Halo, '.auth()->user()->firstName()" :subtitle="now()->translatedFormat('l, j F Y')">
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-5 lg:items-start">
        <div class="contents lg:col-span-3 lg:grid lg:grid-cols-1 lg:gap-5">
            <section class="stitch rounded-3xl bg-brand-700 p-7 text-white" aria-labelledby="saldo">
                <div class="relative">
                    <h2 id="saldo" class="text-sm font-medium text-on-brand">Total saldo</h2>
                    <p class="mt-1 text-4xl font-bold tracking-tight sm:text-5xl">{{ rupiah($balance) }}</p>
                    <dl class="mt-5 grid grid-cols-2 gap-4 text-sm">
                        <div><dt class="flex items-center gap-1.5 text-on-brand"><x-icon name="arrow-down-left" class="size-4" />Masuk bulan ini</dt><dd class="mt-0.5 font-semibold">{{ rupiah($totals['income']) }}</dd></div>
                        <div><dt class="flex items-center gap-1.5 text-on-brand"><x-icon name="arrow-up-right" class="size-4" />Keluar bulan ini</dt><dd class="mt-0.5 font-semibold">{{ rupiah($totals['expense']) }}</dd></div>
                    </dl>
                    <ul class="mt-5 grid gap-x-6 border-t border-brand-500/60 pt-3 text-sm sm:grid-cols-2">
                        @foreach ($wallets as $wallet)
                            <li class="flex items-center gap-2 py-1.5"><x-icon :name="$wallet->icon()" class="size-4 text-brand-300" /><span class="min-w-0 flex-1 truncate">{{ $wallet->name }}</span><span class="font-semibold tabular-nums">{{ rupiah($wallet->balance) }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section class="card p-4 sm:p-5 max-lg:order-2">
                <div class="mb-1 flex items-center justify-between px-2"><h2 class="h2">Transaksi terakhir</h2>@if ($recent->isNotEmpty())<a class="link text-sm" href="{{ route('transactions.index') }}">Lihat semua</a>@endif</div>
                @forelse ($recent as $transaction)
                    <x-transaction-row :transaction="$transaction" show-date />
                @empty
                    <x-empty icon="arrow-left-right" title="Belum ada transaksi">
                        Mulai dari uang sakumu bulan ini, lalu catat tiap kali membayar.
                        <x-slot:action><a class="btn btn-primary" href="{{ route('transactions.create') }}" data-open="add-transaction"><x-icon name="plus" />Tambah transaksi</a></x-slot:action>
                    </x-empty>
                @endforelse
            </section>
        </div>

        <div class="grid grid-cols-1 gap-5 max-lg:order-1 lg:col-span-2">
            <section class="card p-5">
                <div class="mb-4 flex items-center justify-between"><h2 class="h2">Sisa budget {{ now()->translatedFormat('F') }}</h2>@if ($budgets->isNotEmpty())<a class="link text-sm" href="{{ route('budgets.index') }}">Detail</a>@endif</div>
                @if ($budgets->isEmpty())
                    <x-empty icon="wallet" title="Belum ada budget" class="py-5">
                        Bagi uangmu per kategori supaya cukup sampai akhir bulan.
                        <x-slot:action><a class="btn btn-soft" href="{{ route('budgets.edit') }}">Atur budget</a></x-slot:action>
                    </x-empty>
                @else
                    @if ($daily !== null)
                        <p class="mb-5 rounded-xl bg-brand-50 px-4 py-3 text-sm">Aman dipakai <strong class="font-semibold text-accent">{{ rupiah($daily) }} per hari</strong> sampai akhir bulan.</p>
                    @endif
                    <div class="grid gap-5">@foreach ($budgets as $budget)<x-budget-row :budget="$budget" compact />@endforeach</div>
                @endif
            </section>

            <section class="card p-5">
                <div class="mb-4 flex items-center justify-between"><h2 class="h2">Target tabungan</h2>@if ($goals->isNotEmpty())<a class="link text-sm" href="{{ route('savings.index') }}">Detail</a>@endif</div>
                @forelse ($goals as $goal)
                    <div class="mb-4 last:mb-0">
                        <div class="mb-1.5 flex justify-between text-sm"><span class="font-semibold">{{ $goal->name }}</span><span class="font-semibold text-accent">{{ $goal->percent() }}%</span></div>
                        <x-meter :percent="$goal->percent()" :label="'Tabungan '.$goal->name" />
                        <p class="mt-1.5 text-xs text-muted">{{ rupiah($goal->collected()) }} dari {{ rupiah($goal->target) }}</p>
                    </div>
                @empty
                    <p class="text-sm text-muted">Mau beli apa? <a class="link" href="{{ route('savings.index') }}">Buat target pertama</a></p>
                @endforelse
            </section>
        </div>
    </div>
</x-layouts.app>

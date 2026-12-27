@php $filtering = $filters['q'] !== '' || $filters['jenis'] || $filters['kategori'] || $filters['bulan']; @endphp
<x-layouts.app title="Riwayat transaksi">
    <form method="GET" class="grid grid-cols-2 gap-3 lg:grid-cols-[2fr_1fr_1fr_1fr_auto]" role="search">
        <div class="relative col-span-2 lg:col-span-1">
            <label for="q" class="sr-only">Cari transaksi</label>
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-3 text-muted" />
            <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Cari catatan atau kategori" class="input pl-11">
        </div>
        <select name="jenis" class="input" aria-label="Jenis" onchange="this.form.requestSubmit()">
            <option value="">Semua jenis</option>
            <option value="expense" @selected($filters['jenis'] === 'expense')>Pengeluaran</option>
            <option value="income" @selected($filters['jenis'] === 'income')>Pemasukan</option>
        </select>
        <select name="kategori" class="input" aria-label="Kategori" onchange="this.form.requestSubmit()">
            <option value="">Semua kategori</option>
            @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $type => $label)
                <optgroup label="{{ $label }}">
                    @foreach ($categories[$type] ?? [] as $category)<option value="{{ $category->id }}" @selected($filters['kategori'] === $category->id)>{{ $category->name }}</option>@endforeach
                </optgroup>
            @endforeach
        </select>
        <select name="bulan" class="input col-span-2 lg:col-span-1" aria-label="Bulan" onchange="this.form.requestSubmit()">
            <option value="">Semua bulan</option>
            @foreach ($months as $value => $label)<option value="{{ $value }}" @selected($filters['bulan'] === $value)>{{ $label }}</option>@endforeach
        </select>
        <button class="btn btn-soft col-span-2 max-lg:sr-only lg:col-span-1">Cari</button>
    </form>

    @if ($transactions->isEmpty())
        <div class="card mt-5">
            @if ($hasAny)
                <x-empty icon="search" title="Tidak ada yang cocok">
                    Coba kata lain atau longgarkan filternya.
                    <x-slot:action><a class="btn btn-soft" href="{{ route('transactions.index') }}">Hapus filter</a></x-slot:action>
                </x-empty>
            @else
                <x-empty icon="arrow-left-right" title="Belum ada transaksi">
                    Catat pengeluaran pertamamu. Cukup nominal dan kategori.
                    <x-slot:action><a class="btn btn-primary" href="{{ route('transactions.create') }}" data-open="add-transaction"><x-icon name="plus" />Tambah transaksi</a></x-slot:action>
                </x-empty>
            @endif
        </div>
    @else
        <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-1 text-sm text-muted">
            <span>{{ number_format($transactions->total(), 0, ',', '.') }} transaksi</span>
            <span>Masuk <strong class="font-semibold tabular-nums text-good">{{ rupiah($sums['income'] ?? 0) }}</strong></span>
            <span>Keluar <strong class="font-semibold tabular-nums text-ink">{{ rupiah($sums['expense'] ?? 0) }}</strong></span>
            @if ($filtering)<a class="link" href="{{ route('transactions.index') }}">Hapus filter</a>@endif
        </div>
        <div class="card mt-3 px-3 py-2 sm:px-4">
            @foreach ($transactions->groupBy(fn ($t) => $t->date->format('Y-m-d')) as $day)
                @php $date = $day->first()->date; @endphp
                <section class="border-b border-brand-50 py-2 last:border-0">
                    <h2 class="px-2 pb-1 pt-1 text-xs font-semibold text-muted">{{ $date->isToday() ? 'Hari ini, ' : ($date->isYesterday() ? 'Kemarin, ' : '') }}{{ $date->translatedFormat('l, j F Y') }}</h2>
                    @foreach ($day as $transaction)<x-transaction-row :transaction="$transaction" />@endforeach
                </section>
            @endforeach
        </div>
        <x-pager :items="$transactions" />
    @endif
</x-layouts.app>

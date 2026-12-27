<x-layouts.app title="Laporan">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <x-month-nav :month="$month" route="reports.index" :next="! $isCurrent" />
        <a class="btn btn-line" href="{{ route('reports.pdf', ['bulan' => $month->format('Y-m')]) }}"><x-icon name="download" class="size-4" />Ekspor PDF</a>
    </div>

    <section class="card grid gap-5 p-5 sm:p-6 lg:grid-cols-[1fr_auto] lg:items-center" aria-label="Ringkasan bulan">
        <dl class="grid grid-cols-2 gap-x-6 gap-y-5 sm:grid-cols-4">
            <div><dt class="text-sm text-muted">Pemasukan</dt><dd class="text-lg font-semibold">{{ rupiah($totals['income']) }}</dd></div>
            <div><dt class="text-sm text-muted">Pengeluaran</dt><dd class="text-lg font-semibold">{{ rupiah($totals['expense']) }}</dd></div>
            <div><dt class="text-sm text-muted">Ditabung</dt><dd class="text-lg font-semibold">{{ rupiah($totals['saved']) }}</dd></div>
            <div><dt class="text-sm text-muted">Sisa</dt><dd class="text-lg font-semibold {{ $totals['left'] < 0 ? 'text-bad' : 'text-good' }}">{{ rupiah($totals['left']) }}</dd></div>
        </dl>
        @if ($isCurrent && $totals['left'] > 0)
            <a class="btn btn-primary" href="{{ route('savings.index', ['setor' => $totals['left']]) }}"><x-icon name="piggy-bank" />Pindah ke tabungan</a>
        @endif
    </section>

    <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-5 lg:items-start">
        <section class="card p-5 sm:p-6 lg:col-span-3">
            <h2 class="h2">Pengeluaran per kategori</h2>
            @if ($report['rows']->isEmpty())
                <x-empty icon="chart-pie" title="Belum ada pengeluaran">Grafik muncul setelah ada pengeluaran di {{ $month->translatedFormat('F Y') }}.</x-empty>
            @else
                @if ($highlight)
                    <p class="mt-3 rounded-xl bg-warn-soft px-4 py-3 text-sm text-warn"><strong class="font-semibold">{{ $highlight->category->name }} naik {{ $highlight->change }}%</strong> ({{ rupiah($highlight->amount - $highlight->previous) }}) dibanding {{ $report['compared_to'] }}.</p>
                @endif
                <div class="mt-5 grid grid-cols-1 gap-6 sm:grid-cols-[13rem_1fr] sm:items-center">
                    <div class="relative mx-auto size-52">
                        <canvas data-chart="doughnut" role="img" aria-label="Grafik lingkaran pengeluaran per kategori, rinciannya ada di daftar berikut"
                            data-values="{{ json_encode(['labels' => $report['rows']->pluck('category.name'), 'values' => $report['rows']->pluck('amount'), 'colors' => $report['rows']->map(fn ($row) => $row->category->cssColor())]) }}"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center"><span class="text-xs text-muted">Total</span><span class="font-semibold">{{ rupiah($report['total']) }}</span></div>
                    </div>
                    <table class="w-full text-sm">
                        <caption class="sr-only">Pengeluaran per kategori, dibanding {{ $report['compared_to'] }}</caption>
                        <thead class="sr-only"><tr><th>Kategori</th><th>Porsi</th><th>Nominal dan perubahan</th></tr></thead>
                        <tbody>
                            @foreach ($report['rows'] as $row)
                                <tr class="border-b border-brand-50 last:border-0">
                                    <td class="py-2.5"><span class="mr-2 inline-block size-2.5 rounded-full" style="background: {{ $row->category->cssColor() }}"></span><span class="font-medium">{{ $row->category->name }}</span></td>
                                    <td class="px-2 text-right tabular-nums text-muted">{{ $row->share }}%</td>
                                    <td class="py-2.5 text-right leading-snug"><span class="block font-semibold tabular-nums">{{ rupiah($row->amount) }}</span><x-change :value="$row->change" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="mt-4 text-xs text-muted">Naik dan turun dihitung terhadap {{ $report['compared_to'] }}.</p>
            @endif
        </section>

        <section class="card p-5 sm:p-6 lg:col-span-2">
            <h2 class="h2">Tiga bulan terakhir</h2>
            <div class="mt-3 flex gap-5 text-xs text-muted">
                <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-(--cat-2f80ed)"></span>Pemasukan</span>
                <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-(--cat-f47230)"></span>Pengeluaran</span>
            </div>
            <div class="relative mt-3 h-56">
                <canvas data-chart="bars" role="img" aria-label="Grafik batang pemasukan dan pengeluaran, angkanya ada di tabel berikut"
                    data-values="{{ json_encode(['money' => true, 'labels' => $trend->map(fn ($t) => $t->month->translatedFormat('M')), 'series' => [['name' => 'Pemasukan', 'values' => $trend->pluck('income'), 'color' => 'var(--cat-2f80ed)'], ['name' => 'Pengeluaran', 'values' => $trend->pluck('expense'), 'color' => 'var(--cat-f47230)']]]) }}"></canvas>
            </div>
            <table class="mt-4 w-full text-xs">
                <thead class="text-muted"><tr><th class="py-1.5 text-left font-medium">Bulan</th><th class="text-right font-medium">Masuk</th><th class="text-right font-medium">Keluar</th></tr></thead>
                <tbody class="tabular-nums">
                    @foreach ($trend as $item)<tr class="border-t border-brand-50"><td class="py-2">{{ $item->month->translatedFormat('F') }}</td><td class="text-right font-medium">{{ rupiah($item->income) }}</td><td class="text-right font-medium">{{ rupiah($item->expense) }}</td></tr>@endforeach
                </tbody>
            </table>
        </section>
    </div>
</x-layouts.app>

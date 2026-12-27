<x-layouts.app title="Dashboard" :subtitle="now()->translatedFormat('l, j F Y')">
    <dl class="card grid grid-cols-2 gap-px overflow-hidden bg-brand-100 lg:grid-cols-4">
        @foreach ([
            ['Pengguna', $userCount, $newCount.' baru bulan ini'],
            ['Rutin mencatat', $recordingCount, 'Mencatat dalam 30 hari terakhir'],
            ['Transaksi bulan ini', $transactionCount, now()->translatedFormat('F Y')],
            ['Akun nonaktif', $inactiveCount, 'Tidak bisa masuk'],
        ] as [$label, $value, $note])
            <div class="bg-surface p-5"><dt class="text-sm text-muted">{{ $label }}</dt><dd class="mt-1 text-3xl font-bold">{{ number_format($value, 0, ',', '.') }}</dd><dd class="mt-1 text-xs text-muted">{{ $note }}</dd></div>
        @endforeach
    </dl>

    <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-2">
        <section class="card p-5 sm:p-6">
            <h2 class="h2">Pendaftar baru per bulan</h2>
            <div class="relative mt-4 h-60">
                <canvas data-chart="bars" role="img" aria-label="Pendaftar baru: {{ $registrations->map(fn ($r) => $r->month->translatedFormat('F').' '.$r->count)->implode(', ') }}"
                    data-values="{{ json_encode(['labels' => $registrations->map(fn ($r) => $r->month->translatedFormat('M')), 'series' => [['name' => 'Pendaftar', 'values' => $registrations->pluck('count'), 'color' => 'var(--cat-2f80ed)']]]) }}"></canvas>
            </div>
        </section>
        <section class="card p-5 sm:p-6">
            <h2 class="h2">Kategori paling sering dipakai</h2>
            <p class="text-sm text-muted">Jumlah catatan pengeluaran bulan ini</p>
            @if ($popular->isEmpty())
                <p class="mt-6 text-sm text-muted">Belum ada pengeluaran bulan ini.</p>
            @endif
            <ul class="mt-4 grid gap-3.5 text-sm">
                @foreach ($popular as $category)
                    <li><div class="mb-1 flex justify-between"><span class="font-medium">{{ $category->name }}</span><span class="font-semibold tabular-nums">{{ $category->transactions_count }}</span></div>
                        <div class="h-2.5 rounded-r-sm bg-brand-500" style="width: {{ max(1, $category->transactions_count / $popular->first()->transactions_count * 100) }}%"></div></li>
                @endforeach
            </ul>
        </section>
    </div>

    <section class="card mt-5 p-5 sm:p-6">
        <div class="mb-2 flex items-center justify-between"><h2 class="h2">Pengguna terbaru</h2><a class="link text-sm" href="{{ route('admin.users.index') }}">Lihat semua</a></div>
        <ul class="divide-y divide-brand-50">
            @foreach ($latest as $member)
                <li><a href="{{ route('admin.users.show', $member) }}" class="flex items-center gap-3 py-3 hover:bg-brand-25"><x-avatar :user="$member" size="size-10 text-sm" /><span class="min-w-0 flex-1"><span class="block truncate text-sm font-semibold">{{ $member->name }}</span><span class="block truncate text-xs text-muted">{{ $member->campus ?: $member->email }}</span></span><span class="text-xs text-muted">{{ $member->created_at->translatedFormat('j M Y') }}</span></a></li>
            @endforeach
        </ul>
    </section>
    <p class="mt-4 text-xs text-muted">Panel admin hanya menampilkan jumlah. Nominal dan isi catatan pengguna tetap pribadi.</p>
</x-layouts.app>

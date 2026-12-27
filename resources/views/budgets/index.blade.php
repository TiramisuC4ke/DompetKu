<x-layouts.app title="Budget">
    @include('budgets._tabs')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <x-month-nav :month="$month" route="budgets.index" :next="$canGoNext" />
        @if ($budgets->isNotEmpty())<a class="btn btn-primary" href="{{ route('budgets.edit', ['bulan' => $month->format('Y-m')]) }}"><x-icon name="pencil" class="size-4" />Ubah budget</a>@endif
    </div>

    @if ($budgets->isEmpty())
        <div class="card"><x-empty icon="wallet" title="Belum ada budget {{ $month->translatedFormat('F') }}">
            Tentukan batas untuk makan, kos, transport, dan lainnya. Kamu akan diingatkan sebelum habis.
            <x-slot:action><a class="btn btn-primary" href="{{ route('budgets.edit', ['bulan' => $month->format('Y-m')]) }}">Atur budget</a></x-slot:action>
        </x-empty></div>
    @else
        <div class="grid gap-5 lg:grid-cols-3 lg:items-start">
            <section class="card p-5 sm:p-6">
                <h2 class="text-sm text-muted">{{ $spent > $limit ? 'Lewat dari total budget' : 'Sisa total budget' }}</h2>
                <p class="mt-1 text-3xl font-bold {{ $spent > $limit ? 'text-bad' : '' }}">{{ rupiah(abs($limit - $spent)) }}</p>
                <x-meter class="mt-4" :percent="(int) round($spent / $limit * 100)" :status="$spent > $limit ? 'over' : 'ok'" label="Total budget terpakai" />
                <p class="mt-2 text-xs text-muted">{{ rupiah($spent) }} terpakai dari {{ rupiah($limit) }}</p>
                @if ($daily !== null)
                    <div class="mt-5 rounded-xl bg-brand-50 p-4 text-sm"><p class="text-muted">Aman dipakai per hari</p><p class="text-lg font-semibold text-accent">{{ rupiah($daily) }}</p><p class="mt-1 text-xs text-muted">Budget tanpa peringatan, seperti kos, tidak ikut dihitung.</p></div>
                @endif
            </section>
            <section class="card grid gap-6 p-5 sm:p-6 lg:col-span-2">
                <h2 class="sr-only">Budget per kategori</h2>
                @foreach ($budgets as $budget)<x-budget-row :budget="$budget" />@endforeach
            </section>
        </div>
    @endif
</x-layouts.app>

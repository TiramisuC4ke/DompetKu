<x-layouts.app title="Budget">
    @include('budgets._tabs')
    @if ($suggested && $goals->isNotEmpty())
        <p class="mb-5 rounded-xl bg-brand-50 px-4 py-3 text-sm">Sisa uangmu <strong class="font-semibold">{{ rupiah($suggested) }}</strong>. Pilih target yang mau diisi.</p>
    @endif

    <div class="grid gap-5 md:grid-cols-2">
        @foreach ($goals as $goal)
            <article class="card p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-accent"><x-icon :name="$goal->percent() === 100 ? 'circle-check' : 'target'" /></span>
                    <div class="min-w-0 flex-1">
                        <h2 class="truncate font-semibold">{{ $goal->name }}</h2>
                        <p class="text-xs text-muted">{{ $goal->due_date ? 'Tenggat '.$goal->due_date->translatedFormat('j F Y') : 'Tanpa tenggat' }}</p>
                    </div>
                    <button type="button" class="icon-btn -mr-2 -mt-1" data-open="edit-goal-{{ $goal->id }}" aria-label="Ubah target {{ $goal->name }}"><x-icon name="pencil" class="size-4.5" /></button>
                </div>
                <div class="mt-5 flex items-end justify-between gap-3">
                    <p class="text-2xl font-bold">{{ rupiah($goal->collected()) }}</p>
                    <p class="text-lg font-semibold text-accent">{{ $goal->percent() }}%</p>
                </div>
                <x-meter class="mt-2 h-3" :percent="$goal->percent()" :label="'Tabungan '.$goal->name" />
                <p class="mt-2 text-sm text-muted">{{ $goal->remaining() ? 'Kurang '.rupiah($goal->remaining()).' lagi dari '.rupiah($goal->target) : 'Target '.rupiah($goal->target).' tercapai' }}</p>
                <button type="button" class="btn btn-primary mt-5 w-full" data-open="deposit-{{ $goal->id }}"><x-icon name="plus" />Tambah setoran</button>

                @if ($goal->deposits->isNotEmpty())
                    <details class="group mt-4 border-t border-brand-50 pt-3">
                        <summary class="flex min-h-9 cursor-pointer list-none items-center justify-between text-sm font-medium text-muted">Riwayat setoran ({{ $goal->deposits->count() }})<x-icon name="chevron-down" class="size-4 group-open:rotate-180" /></summary>
                        <ul class="mt-1 text-sm">
                            @foreach ($goal->deposits as $deposit)
                                <li class="flex items-center gap-3 py-1">
                                    <span class="flex-1 text-muted">{{ $deposit->date->translatedFormat('j M Y') }} · {{ $deposit->wallet->name }}</span>
                                    <span class="font-semibold tabular-nums">{{ rupiah($deposit->amount) }}</span>
                                    <button type="button" class="icon-btn size-9 text-muted" data-open="cancel-deposit-{{ $deposit->id }}" aria-label="Batalkan setoran {{ rupiah($deposit->amount) }}"><x-icon name="x" class="size-4" /></button>
                                </li>
                            @endforeach
                        </ul>
                    </details>
                @endif
            </article>
        @endforeach

        <button type="button" data-open="new-goal" class="flex min-h-44 flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-brand-200 p-6 text-center text-accent hover:bg-brand-50">
            <x-icon name="piggy-bank" class="size-8" />
            <span class="font-semibold">{{ $goals->isEmpty() ? 'Buat target pertamamu' : 'Target baru' }}</span>
            <span class="max-w-60 text-sm text-muted">Laptop, wisuda, atau dana darurat</span>
        </button>
    </div>

    <x-dialog id="new-goal" title="Target baru" :open="$errors->getBag('goal')->any()">
        <form method="POST" action="{{ route('savings.store') }}" class="grid gap-4">
            @csrf
            <x-field label="Nama target" name="name" bag="goal" maxlength="40" placeholder="Misalnya Laptop" required />
            <x-field label="Jumlah target" name="target" bag="goal" money required />
            <x-field label="Tenggat (opsional)" name="due_date" bag="goal" type="date" />
            <button class="btn btn-primary mt-1">Buat target</button>
        </form>
    </x-dialog>

    @foreach ($goals as $goal)
        <x-dialog :id="'deposit-'.$goal->id" :title="'Setor ke '.$goal->name" :open="$errors->getBag('deposit'.$goal->id)->any()">
            <form method="POST" action="{{ route('savings.deposit', $goal) }}" class="grid gap-4">
                @csrf
                <x-field label="Jumlah setoran" name="amount" :bag="'deposit'.$goal->id" :value="$suggested" money required autofocus />
                <x-field label="Ambil dari" name="wallet_id" :bag="'deposit'.$goal->id" :value="$wallets->sortByDesc('balance')->first()?->id" :options="$wallets->mapWithKeys(fn ($w) => [$w->id => $w->name.' ('.rupiah($w->balance).')'])->all()" hint="Saldo dompet ini akan berkurang." />
                <button class="btn btn-primary mt-1">Setor</button>
            </form>
        </x-dialog>
        <x-dialog :id="'edit-goal-'.$goal->id" title="Ubah target" :open="$errors->getBag('goal'.$goal->id)->any()">
            <form method="POST" action="{{ route('savings.update', $goal) }}" class="grid gap-4">
                @csrf @method('PUT')
                <x-field label="Nama target" name="name" :bag="'goal'.$goal->id" :value="$goal->name" maxlength="40" required />
                <x-field label="Jumlah target" name="target" :bag="'goal'.$goal->id" :value="$goal->target" money required />
                <x-field label="Tenggat (opsional)" name="due_date" :bag="'goal'.$goal->id" type="date" :value="$goal->due_date?->format('Y-m-d')" />
                <div class="mt-1 grid grid-cols-2 gap-3">
                    <button type="button" class="btn btn-danger-soft" data-open="delete-goal-{{ $goal->id }}">Hapus target</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </x-dialog>
        <x-confirm :id="'delete-goal-'.$goal->id" :title="'Hapus target '.$goal->name.'?'" :action="route('savings.destroy', $goal)" button="Hapus">
            Tabungan {{ rupiah($goal->collected()) }} akan kembali ke dompet asalnya.
        </x-confirm>
        @foreach ($goal->deposits as $deposit)
            <x-confirm :id="'cancel-deposit-'.$deposit->id" title="Batalkan setoran?" :action="route('savings.deposit.cancel', [$goal, $deposit])" button="Batalkan setoran">
                {{ rupiah($deposit->amount) }} akan kembali ke {{ $deposit->wallet->name }}.
            </x-confirm>
        @endforeach
    @endforeach
</x-layouts.app>

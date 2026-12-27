{{-- Dipakai untuk tambah (lembar "+" dan halaman tambah) dan ubah transaksi. --}}
@php
    $bag = $transaction ? 'default' : 'transaction';
    $messages = $errors->getBag($bag);
    $get = fn ($key, $default) => $messages->any() ? old($key, $default) : $default;
    $type = $get('type', $transaction?->type ?? 'expense') === 'income' ? 'income' : 'expense';
    $walletId = $get('wallet_id', $transaction?->wallet_id ?? $lastWalletId ?? $formWallets->first()?->id);
@endphp
<form method="POST" action="{{ $transaction ? route('transactions.update', $transaction) : route('transactions.store') }}" class="grid gap-5"
    x-data="transactionForm(@js($type), @js((string) $get('amount', $transaction?->amount ?? '')))">
    @csrf
    @if ($transaction) @method('PUT') @endif

    <fieldset class="grid grid-cols-2 gap-1 rounded-xl bg-brand-50 p-1">
        <legend class="sr-only">Jenis transaksi</legend>
        @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $value => $label)
            <label class="flex min-h-10 items-center justify-center rounded-lg text-sm font-semibold text-muted has-checked:bg-raised has-checked:text-accent has-checked:shadow-sm has-focus-visible:outline-3 has-focus-visible:outline-brand-300">
                <input type="radio" name="type" value="{{ $value }}" class="sr-only" x-model="type" @checked($type === $value)>{{ $label }}
            </label>
        @endforeach
    </fieldset>

    <div>
        <label for="{{ $bag }}-amount" class="label">Nominal</label>
        <div class="flex items-center gap-2 rounded-2xl border px-4 focus-within:border-brand-500 focus-within:outline-3 focus-within:outline-brand-100 {{ $messages->has('amount') ? 'border-bad' : 'border-brand-200' }}">
            <span class="text-xl font-semibold text-muted">Rp</span>
            <input id="{{ $bag }}-amount" name="amount" type="text" inputmode="numeric" autocomplete="off" required data-money x-model="amount" placeholder="0" @if (! $transaction) autofocus @endif
                @if ($messages->has('amount')) aria-invalid="true" aria-describedby="{{ $bag }}-amount-error" @endif
                class="min-h-15 w-full min-w-0 bg-transparent text-3xl font-bold outline-none placeholder:text-brand-200">
        </div>
        @error('amount', $bag)<p id="{{ $bag }}-amount-error" class="mt-1.5 text-sm text-bad">{{ $message }}</p>@enderror
        @if (! $transaction)
            <div class="mt-2.5 flex flex-wrap gap-2" x-show="type === 'expense'">
                @foreach ([5000, 10000, 15000, 20000, 50000] as $quick)
                    <button type="button" @click="pick({{ $quick }})" class="min-h-9 rounded-full bg-brand-50 px-3 text-xs font-semibold text-accent hover:bg-brand-100">{{ number_format($quick, 0, ',', '.') }}</button>
                @endforeach
            </div>
        @endif
    </div>

    @foreach (['expense', 'income'] as $group)
        <fieldset x-show="type === '{{ $group }}'" :disabled="type !== '{{ $group }}'" @if ($type !== $group) x-cloak disabled @endif>
            <legend class="label">Kategori</legend>
            <div class="grid grid-cols-4 gap-2">
                @foreach ($formCategories[$group] ?? [] as $category)
                    <label class="flex flex-col items-center gap-1.5 rounded-xl border border-transparent px-1 py-2 text-center text-xs font-medium leading-tight hover:bg-brand-25 has-checked:border-brand-500 has-checked:bg-brand-50 has-checked:text-accent has-focus-visible:outline-3 has-focus-visible:outline-brand-300">
                        <input type="radio" name="category_id" value="{{ $category->id }}" class="sr-only" required @checked((int) $get('category_id', $transaction?->category_id) === $category->id)>
                        <x-category-icon :category="$category" />{{ $category->name }}
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endforeach
    @error('category_id', $bag)<p class="-mt-3 text-sm text-bad">{{ $message }}</p>@enderror

    <div class="grid grid-cols-2 gap-3">
        <x-field label="Dompet" name="wallet_id" :bag="$bag" :value="$walletId" :options="$formWallets->pluck('name', 'id')->all()" />
        <x-field label="Tanggal" name="date" type="date" :bag="$bag" :value="$transaction?->date->format('Y-m-d') ?? now()->format('Y-m-d')" max="{{ now()->format('Y-m-d') }}" required />
    </div>
    <x-field label="Catatan (opsional)" name="note" :bag="$bag" :value="$transaction?->note" maxlength="120" placeholder="Misalnya nasi + es teh" autocomplete="off" />

    <button class="btn btn-primary min-h-12 text-base">{{ $transaction ? 'Simpan perubahan' : 'Simpan' }}</button>
</form>

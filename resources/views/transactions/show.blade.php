<x-layouts.app title="Detail transaksi" :back="route('transactions.index')" :fab="false">
    <div class="mx-auto max-w-lg">
        <article class="card p-5 sm:p-6">
            <div class="flex flex-col items-center text-center">
                <x-category-icon :category="$transaction->category" size="size-16" />
                <p class="mt-3 text-sm text-muted">{{ $transaction->isIncome() ? 'Pemasukan' : 'Pengeluaran' }}</p>
                <p class="text-3xl font-bold {{ $transaction->isIncome() ? 'text-good' : '' }}">{{ $transaction->isIncome() ? '+' : '−' }}{{ rupiah($transaction->amount) }}</p>
            </div>
            <dl class="mt-6 divide-y divide-brand-50 text-sm">
                @foreach ([
                    'Kategori' => $transaction->category->name,
                    'Dompet' => $transaction->wallet->name,
                    'Tanggal' => $transaction->date->translatedFormat('l, j F Y'),
                    'Catatan' => $transaction->note ?: 'Tidak ada',
                    'Dicatat' => $transaction->created_at->translatedFormat('j M Y, H.i'),
                ] as $term => $value)
                    <div class="flex justify-between gap-6 py-3"><dt class="text-muted">{{ $term }}</dt><dd class="min-w-0 break-words text-right font-medium">{{ $value }}</dd></div>
                @endforeach
            </dl>
            <div class="mt-5 grid grid-cols-2 gap-3">
                <button type="button" class="btn btn-danger-soft" data-open="delete-transaction"><x-icon name="trash-2" />Hapus</button>
                <button type="button" class="btn btn-primary" data-open="edit-transaction"><x-icon name="pencil" />Ubah</button>
            </div>
        </article>
    </div>
    <x-dialog id="edit-transaction" title="Ubah transaksi" :open="$errors->any()">@include('transactions._form')</x-dialog>
    <x-confirm id="delete-transaction" title="Hapus transaksi ini?" :action="route('transactions.destroy', $transaction)" button="Hapus">
        {{ $transaction->category->name }} {{ rupiah($transaction->amount) }} akan dihapus dan saldo {{ $transaction->wallet->name }} disesuaikan.
    </x-confirm>
</x-layouts.app>

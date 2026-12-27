@props(['transaction', 'showDate' => false])
<a href="{{ route('transactions.show', $transaction) }}" class="flex items-center gap-3 rounded-xl px-2 py-2.5 hover:bg-brand-25">
    <x-category-icon :category="$transaction->category" />
    <span class="min-w-0 flex-1">
        <span class="block truncate text-sm font-semibold">{{ $transaction->note ?: $transaction->category->name }}</span>
        <span class="block truncate text-xs text-muted">
            {{ $transaction->category->name }} · {{ $transaction->wallet->name }}@if ($showDate) · {{ $transaction->date->isToday() ? 'Hari ini' : $transaction->date->translatedFormat('j M') }}@endif
        </span>
    </span>
    <span class="shrink-0 text-sm font-semibold tabular-nums {{ $transaction->isIncome() ? 'text-good' : 'text-ink' }}">
        {{ $transaction->isIncome() ? '+' : '−' }}{{ rupiah($transaction->amount) }}
    </span>
</a>

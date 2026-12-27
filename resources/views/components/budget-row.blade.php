@props(['budget', 'compact' => false])
@php $status = $budget->status(); @endphp
<div class="flex items-start gap-3">
    <x-category-icon :category="$budget->category" :size="$compact ? 'size-10' : 'size-11'" />
    <div class="min-w-0 flex-1">
        <div class="mb-1.5 flex items-baseline justify-between gap-3">
            <p class="truncate text-sm font-semibold">{{ $budget->category->name }}</p>
            <p class="shrink-0 text-sm font-semibold tabular-nums {{ ['over' => 'text-bad', 'low' => 'text-warn'][$status] ?? 'text-ink' }}">
                {{ $status === 'over' ? 'Lewat '.rupiah(-$budget->remaining()) : 'Sisa '.rupiah($budget->remaining()) }}
            </p>
        </div>
        <x-meter :percent="$budget->usedPercent()" :status="$status" :label="'Budget '.$budget->category->name.' terpakai'" />
        <div class="mt-1.5 flex flex-wrap items-center justify-between gap-x-3 gap-y-1 text-xs text-muted">
            <span class="tabular-nums">{{ rupiah($budget->spent) }} dari {{ rupiah($budget->limit) }}</span>
            @if ($status === 'over')
                <span class="badge bg-bad-soft text-bad"><x-icon name="circle-alert" class="size-3.5" />Lewat batas</span>
            @elseif ($status === 'low')
                <span class="badge bg-warn-soft text-warn"><x-icon name="triangle-alert" class="size-3.5" />Menipis</span>
            @elseif ($status === 'full')
                <span>Sudah terpakai semua</span>
            @elseif (! $compact)
                <span>{{ $budget->alert_percent ? "Diingatkan saat sisa {$budget->alert_percent}%" : 'Tanpa peringatan' }}</span>
            @endif
        </div>
    </div>
</div>

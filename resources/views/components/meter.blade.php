@props(['percent', 'label', 'status' => 'ok'])
@php
    $fill = ['ok' => 'bg-brand-500', 'full' => 'bg-brand-300', 'low' => 'bg-warn-fill', 'over' => 'bg-bad-fill'][$status];
    $track = ['ok' => 'bg-brand-100', 'full' => 'bg-brand-100', 'low' => 'bg-warn-soft', 'over' => 'bg-bad-soft'][$status];
@endphp
<div role="progressbar" aria-label="{{ $label }}" aria-valuenow="{{ min(100, $percent) }}" aria-valuemin="0" aria-valuemax="100" {{ $attributes->merge(['class' => "h-2.5 overflow-hidden rounded-full {$track}"]) }}>
    <div class="h-full rounded-full {{ $fill }}" style="width: {{ min(100, max($percent > 0 ? 2 : 0, $percent)) }}%"></div>
</div>

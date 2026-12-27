@props(['value'])
@if ($value === null)
    <span class="text-xs text-muted">Baru</span>
@elseif ($value === 0)
    <span class="text-xs text-muted">Tetap</span>
@else
    <span class="text-xs font-semibold {{ $value > 0 ? 'text-bad' : 'text-good' }}">{{ $value > 0 ? 'Naik' : 'Turun' }} {{ abs($value) }}%</span>
@endif

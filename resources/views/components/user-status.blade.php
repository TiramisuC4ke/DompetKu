@props(['user'])
@if ($user->is_active)
    <span class="badge bg-good-soft text-good"><x-icon name="check" class="size-3.5" />Aktif</span>
@else
    <span class="badge bg-bad-soft text-bad"><x-icon name="power" class="size-3.5" />Nonaktif</span>
@endif

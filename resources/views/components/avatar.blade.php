@props(['user', 'size' => 'size-11 text-sm'])
@if ($user->photo_path && $user->is(auth()->user()))
    <img src="{{ route('profile.photo') }}?v={{ $user->updated_at->timestamp }}" alt="Foto {{ $user->name }}" {{ $attributes->merge(['class' => "{$size} shrink-0 rounded-full object-cover"]) }}>
@else
    <span aria-hidden="true" {{ $attributes->merge(['class' => "{$size} inline-flex shrink-0 items-center justify-center rounded-full bg-brand-100 font-semibold text-accent"]) }}>{{ $user->initials() }}</span>
@endif

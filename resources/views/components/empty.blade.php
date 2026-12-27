@props(['icon', 'title'])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center px-4 py-10 text-center']) }}>
    <span class="mb-4 inline-flex size-14 items-center justify-center rounded-2xl bg-brand-50 text-accent"><x-icon :name="$icon" class="size-7" /></span>
    <p class="font-semibold">{{ $title }}</p>
    <div class="mt-1 max-w-sm text-sm text-muted">{{ $slot }}</div>
    @isset($action)<div class="mt-5">{{ $action }}</div>@endisset
</div>

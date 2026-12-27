@props(['category', 'size' => 'size-11'])
<span {{ $attributes->merge(['class' => "inline-flex {$size} shrink-0 items-center justify-center rounded-xl"]) }}
    style="background: color-mix(in srgb, {{ $category->cssColor() }} 16%, var(--color-surface)); color: color-mix(in srgb, {{ $category->cssColor() }} 78%, var(--color-ink))">
    <x-icon :name="$category->icon" class="size-[46%]" />
</span>

@props(['name'])
@php
    static $icons = [];
    $icons[$name] ??= trim(preg_replace(['/<!--.*?-->/s', '/^.*?<svg[^>]*>/s', '/<\/svg>\s*$/'], '', file_get_contents(resource_path("icons/{$name}.svg"))));
@endphp
<svg {{ $attributes->merge(['class' => str_contains($attributes->get('class', ''), 'size-') ? 'shrink-0' : 'size-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$name] !!}</svg>

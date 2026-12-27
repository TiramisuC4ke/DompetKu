@props(['label', 'name', 'bag' => 'default', 'type' => 'text', 'value' => null, 'hint' => null, 'money' => false, 'options' => null])
@php
    $messages = $errors->getBag($bag);
    $id = "{$bag}-{$name}";
    $error = $messages->first($name);
    $current = $type !== 'password' && $messages->any() ? old($name, $value) : $value;
    $current = $money && is_numeric($current) ? number_format((int) $current, 0, ',', '.') : $current;
    $describedBy = trim(($error ? "{$id}-error " : '').($hint ? "{$id}-hint" : ''));
    $shared = $attributes->merge(['class' => 'input', 'id' => $id, 'name' => $name, 'aria-invalid' => $error ? 'true' : null, 'aria-describedby' => $describedBy ?: null]);
@endphp
<div>
    <label for="{{ $id }}" class="label">{{ $label }}</label>
    @if ($options !== null)
        <select {{ $shared }}>
            @foreach ($options as $key => $text)
                <option value="{{ $key }}" @selected((string) $current === (string) $key)>{{ $text }}</option>
            @endforeach
        </select>
    @elseif ($money)
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-sm font-medium text-muted">Rp</span>
            <input {{ $shared->merge(['class' => 'pl-10']) }} type="text" inputmode="numeric" autocomplete="off" data-money value="{{ $current }}">
        </div>
    @elseif ($type === 'password')
        <div class="relative" x-data="{ show: false }">
            <input {{ $shared->merge(['class' => 'pr-12']) }} type="password" :type="show ? 'text' : 'password'">
            <button type="button" class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-muted" @click="show = !show" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" aria-label="Tampilkan kata sandi">
                <x-icon name="eye" x-show="!show" /><x-icon name="eye-off" x-show="show" x-cloak />
            </button>
        </div>
    @else
        <input {{ $shared }} type="{{ $type }}" value="{{ $current }}">
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm text-bad">{{ $error }}</p>
    @endif
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
    @endif
</div>

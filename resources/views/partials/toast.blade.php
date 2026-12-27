@foreach (['status' => ['circle-check', 'bg-toast text-white', 'text-brand-300', 5000], 'warning' => ['triangle-alert', 'bg-warn-soft text-warn border border-warn-fill', '', 8000]] as $kind => [$icon, $style, $iconStyle, $time])
    @if (session($kind))
        <div x-data="{ open: true }" x-init="setTimeout(() => open = false, {{ $time }})" x-show="open" x-transition.opacity role="status"
            class="fixed inset-x-4 top-4 z-50 mx-auto flex max-w-md items-start gap-3 rounded-2xl px-4 py-3 text-sm font-medium shadow-lg {{ $style }}">
            <x-icon :name="$icon" class="mt-0.5 size-5 {{ $iconStyle }}" />
            <p class="flex-1">{{ session($kind) }}</p>
            <button type="button" @click="open = false" aria-label="Tutup pesan" class="-m-2 p-2"><x-icon name="x" class="size-4" /></button>
        </div>
    @endif
@endforeach

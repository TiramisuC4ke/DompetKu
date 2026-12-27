@props(['id', 'title', 'open' => false])
<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-title" @if ($open) data-auto-open @endif>
    <div class="p-5 sm:p-6">
        <div class="mb-4 flex items-center justify-between gap-3">
            <h2 id="{{ $id }}-title" class="text-lg font-semibold">{{ $title }}</h2>
            <button type="button" class="icon-btn -mr-2" data-close aria-label="Tutup"><x-icon name="x" /></button>
        </div>
        {{ $slot }}
    </div>
</dialog>

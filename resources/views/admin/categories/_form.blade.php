@php
    $bag = $category ? "category{$category->id}" : 'category';
    $messages = $errors->getBag($bag);
    $icon = $messages->any() ? old('icon') : ($category?->icon ?? 'package');
    $color = $messages->any() ? old('color') : ($category?->color ?? '#2F80ED');
@endphp
<form method="POST" action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="grid gap-4">
    @csrf
    @if ($category) @method('PUT') @else
        <x-field label="Jenis" name="type" :bag="$bag" :options="['expense' => 'Pengeluaran', 'income' => 'Pemasukan']" />
    @endif
    <x-field label="Nama kategori" name="name" :bag="$bag" :value="$category?->name" maxlength="40" required />
    <fieldset><legend class="label">Ikon</legend>
        <div class="grid grid-cols-6 gap-2 sm:grid-cols-9">
            @foreach (\App\Models\Category::ICONS as $option)
                <label class="flex aspect-square items-center justify-center rounded-xl border border-brand-100 text-muted hover:bg-brand-25 has-checked:border-brand-500 has-checked:bg-brand-50 has-checked:text-accent has-focus-visible:outline-3 has-focus-visible:outline-brand-300"><input type="radio" name="icon" value="{{ $option }}" class="sr-only" aria-label="{{ $option }}" @checked($icon === $option)><x-icon :name="$option" /></label>
            @endforeach
        </div>
        @error('icon', $bag)<p class="mt-1.5 text-sm text-bad">{{ $message }}</p>@enderror
    </fieldset>
    <fieldset><legend class="label">Warna</legend>
        <div class="flex flex-wrap gap-2">
            @foreach (\App\Models\Category::COLORS as $hex => $name)
                <label class="flex size-10 items-center justify-center rounded-full border-2 border-transparent has-checked:border-ink has-focus-visible:outline-3 has-focus-visible:outline-brand-300" title="{{ $name }}"><input type="radio" name="color" value="{{ $hex }}" class="sr-only" aria-label="{{ $name }}" @checked($color === $hex)><span class="size-7 rounded-full" style="background: var(--cat-{{ strtolower(substr($hex, 1)) }})"></span></label>
            @endforeach
        </div>
        @error('color', $bag)<p class="mt-1.5 text-sm text-bad">{{ $message }}</p>@enderror
    </fieldset>
    <button class="btn btn-primary mt-1">{{ $category ? 'Simpan' : 'Tambah kategori' }}</button>
</form>

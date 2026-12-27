<x-layouts.app title="Kelola kategori">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-muted">Kategori ini dipakai semua pengguna saat mencatat.</p>
        <button type="button" class="btn btn-primary" data-open="new-category"><x-icon name="plus" />Tambah kategori</button>
    </div>
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 lg:items-start">
        @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $type => $label)
            <section class="card p-5 sm:p-6">
                <h2 class="h2">{{ $label }}</h2>
                <ul class="mt-2 divide-y divide-brand-50">
                    @foreach ($groups[$type] ?? [] as $category)
                        <li class="flex items-center gap-3 py-3">
                            <x-category-icon :category="$category" size="size-10" class="{{ $category->is_active ? '' : 'opacity-40' }}" />
                            <span class="min-w-0 flex-1"><span class="block truncate text-sm font-semibold {{ $category->is_active ? '' : 'text-muted' }}">{{ $category->name }}</span><span class="text-xs text-muted">{{ $category->is_active ? $category->transactions_count.' transaksi' : 'Disembunyikan' }}</span></span>
                            <form method="POST" action="{{ route('admin.categories.toggle', $category) }}">@csrf @method('PUT')<button class="btn {{ $category->is_active ? 'btn-soft' : 'btn-line' }} min-h-10 px-2.5 text-xs" aria-label="{{ $category->is_active ? 'Sembunyikan' : 'Aktifkan' }} {{ $category->name }}">{{ $category->is_active ? 'Sembunyikan' : 'Aktifkan' }}</button></form>
                            <button type="button" class="icon-btn -mr-2 size-10" data-open="category-{{ $category->id }}" aria-label="Ubah {{ $category->name }}"><x-icon name="pencil" class="size-4.5" /></button>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
    <x-dialog id="new-category" title="Tambah kategori" :open="$errors->getBag('category')->any()">@include('admin.categories._form', ['category' => null])</x-dialog>
    @foreach ($groups->flatten() as $category)
        <x-dialog :id="'category-'.$category->id" title="Ubah kategori" :open="$errors->getBag('category'.$category->id)->any()">@include('admin.categories._form')</x-dialog>
    @endforeach
</x-layouts.app>

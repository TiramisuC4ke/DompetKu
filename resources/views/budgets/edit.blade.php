<x-layouts.app  title="Atur budget" :subtitle="$month->translatedFormat('F Y')" :back="route('budgets.index', ['bulan' => $month->format('Y-m')])" :fab="false">
    <form method="POST" action="{{ route('budgets.update') }}" class="mx-auto max-w-2xl" x-data="budgetForm({{ $income }})" @input="$nextTick(() => sum())">
        @csrf @method('PUT')
        <input type="hidden" name="bulan" value="{{ $month->format('Y-m') }}">
        @if ($copied)<p class="mb-4 rounded-xl bg-brand-50 px-4 py-3 text-sm">Sudah diisi dengan budget terakhirmu. Sesuaikan bila perlu, lalu simpan.</p>@endif
        @if ($errors->any())<p class="mb-4 rounded-xl bg-bad-soft px-4 py-3 text-sm text-bad" role="alert">{{ $errors->first() }}</p>@endif

        <div class="card divide-y divide-brand-50 px-4 sm:px-6">
            <div class="grid grid-cols-2 gap-2 py-3 text-xs font-medium text-muted sm:grid-cols-[1fr_11rem_10rem] sm:gap-x-3" aria-hidden="true"><span class="max-sm:hidden">Kategori</span><span>Batas sebulan</span><span>Ingatkan saat sisa</span></div>
            @foreach ($categories as $category)
                @php
                    $budget = $existing->get($category->id);
                    $limit = old("limits.{$category->id}", $budget?->limit);
                    $alert = old('limits') !== null ? old("alerts.{$category->id}") : ($budget ? $budget->alert_percent : 20);
                @endphp
                <div class="grid grid-cols-[auto_1fr] items-center gap-x-3 gap-y-2 py-4 sm:grid-cols-[auto_1fr_11rem_10rem]">
                    <x-category-icon :category="$category" size="size-10" />
                    <span class="text-sm font-semibold">{{ $category->name }}</span>
                    <div class="col-span-2 grid grid-cols-2 gap-2 sm:contents">
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-sm text-muted">Rp</span>
                            <input name="limits[{{ $category->id }}]" value="{{ is_numeric($limit) && $limit > 0 ? number_format((int) $limit, 0, ',', '.') : '' }}" aria-label="Batas {{ $category->name }}" class="input pl-10 text-right" inputmode="numeric" autocomplete="off" placeholder="Tanpa batas" data-money data-limit>
                        </div>
                        <select name="alerts[{{ $category->id }}]" class="input" aria-label="Ingatkan saat sisa budget {{ $category->name }}">
                            <option value="">Tidak perlu</option>
                            @foreach ($alertOptions as $option)<option value="{{ $option }}" @selected((int) $alert === $option)>{{ $option }}%</option>@endforeach
                        </select>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="mt-3 text-xs text-muted">Kosongkan batas untuk kategori yang tidak perlu dibudgetkan. Pilih "Tidak perlu" untuk biaya tetap seperti kos.</p>

        <div class="card sticky bottom-24 mt-5 flex items-center justify-between gap-3 p-4 shadow-lg shadow-brand-700/10 lg:bottom-6">
            <div class="text-sm">
                <p>Total budget <strong class="font-semibold tabular-nums" x-text="rupiah(total)"></strong></p>
                <p class="text-xs text-muted" x-show="income > 0 && total <= income">Pemasukan <span x-text="rupiah(income)"></span>, belum dibagi <span x-text="rupiah(income - total)"></span></p>
                <p class="text-xs font-medium text-warn" x-show="income > 0 && total > income" x-cloak>Lebih <span x-text="rupiah(total - income)"></span> dari pemasukan bulan ini</p>
            </div>
            <button class="btn btn-primary shrink-0">Simpan</button>
        </div>
    </form>
</x-layouts.app>

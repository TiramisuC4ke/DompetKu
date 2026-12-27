<button type="button" data-theme-toggle aria-label="Ganti mode terang atau gelap" title="Ganti mode terang atau gelap" {{ $attributes->merge(['class' => 'icon-btn']) }}>
    <x-icon name="moon" class="size-5 dark:hidden" /><x-icon name="sun" class="hidden size-5 dark:block" />
</button>

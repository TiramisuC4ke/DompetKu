@props(['title'])
<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')</head>
<body class="bg-surface">
    @include('partials.toast')
    <div class="min-h-dvh lg:grid lg:grid-cols-2">
        <div class="stitch bg-brand-700 px-7 pb-14 pt-9 text-white lg:flex lg:flex-col lg:justify-between lg:p-14">
            <x-logo light class="relative lg:text-2xl" />
            <div class="relative mt-6 lg:mt-0">
                <p class="max-w-md text-xl font-semibold leading-snug lg:text-4xl lg:leading-tight">Uang saku cukup sampai akhir bulan.</p>
                <p class="mt-2 max-w-sm text-sm text-on-brand lg:mt-4 lg:text-base">Catat pengeluaran dalam hitungan detik, atur budget, dan lihat ke mana uangmu pergi.</p>
            </div>
            <p class="relative hidden text-sm text-on-brand lg:block">Aplikasi pencatat keuangan mahasiswa</p>
        </div>
        <main class="relative -mt-6 flex items-center justify-center rounded-t-3xl bg-surface px-6 py-9 lg:mt-0 lg:rounded-none">
            <x-theme-toggle class="absolute right-4 top-4" />
            <div class="w-full max-w-sm">{{ $slot }}</div>
        </main>
    </div>
</body>
</html>

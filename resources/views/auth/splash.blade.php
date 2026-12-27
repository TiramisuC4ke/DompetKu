<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <meta http-equiv="refresh" content="2.5;url={{ route('login') }}">
</head>
<body class="bg-brand-700">
    <main class="stitch flex min-h-dvh flex-col items-center justify-center px-6 text-center text-white">
        <h1><x-logo light size="text-4xl sm:text-5xl" /></h1>
        <p class="mt-4 text-on-brand">Pencatat keuangan mahasiswa</p>
        <div class="mt-10 h-1 w-36 overflow-hidden rounded-full bg-brand-900"><div class="h-full origin-left bg-brand-300" style="animation: splash-bar 2.3s ease-out"></div></div>
        <a href="{{ route('login') }}" class="relative mt-8 rounded-lg px-4 py-3 text-sm font-semibold text-white underline-offset-4 hover:underline">Langsung masuk</a>
    </main>
</body>
</html>

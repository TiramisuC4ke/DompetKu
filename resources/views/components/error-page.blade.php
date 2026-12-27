@props(['title'])
<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')</head>
<body class="flex min-h-dvh flex-col items-center justify-center px-6 text-center">
    <x-logo />
    <h1 class="mt-8 text-2xl font-bold">{{ $title }}</h1>
    <p class="mt-2 max-w-sm text-muted">{{ $slot }}</p>
    <a href="{{ auth()->check() ? route(auth()->user()->homeRoute()) : route('login') }}" class="btn btn-primary mt-6">{{ auth()->check() ? 'Kembali ke halaman utama' : 'Ke halaman masuk' }}</a>
</body>
</html>

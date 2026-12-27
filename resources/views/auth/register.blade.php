<x-layouts.guest title="Daftar">
    <h1 class="text-2xl font-bold">Buat akun</h1>
    <p class="mt-1 text-sm text-muted">Gratis, dan langsung bisa dipakai mencatat.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 grid gap-4">
        @csrf
        <x-field label="Nama lengkap" name="name" autocomplete="name" maxlength="80" required autofocus />
        <x-field label="Email" name="email" type="email" autocomplete="username" required />
        <x-field label="Kata sandi" name="password" type="password" autocomplete="new-password" minlength="8" hint="Minimal 8 karakter." required />
        <x-field label="Ulangi kata sandi" name="password_confirmation" type="password" autocomplete="new-password" required />
        <button class="btn btn-primary mt-1">Daftar</button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">Sudah punya akun? <a class="link" href="{{ route('login') }}">Masuk</a></p>
</x-layouts.guest>

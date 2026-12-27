<x-layouts.guest title="Masuk">
    <h1 class="text-2xl font-bold">Masuk</h1>
    <p class="mt-1 text-sm text-muted">Lanjutkan catatan keuanganmu.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-6 grid gap-4" x-data x-ref="form">
        @csrf
        <x-field label="Email" name="email" type="email" autocomplete="username" required autofocus />
        <x-field label="Kata sandi" name="password" type="password" autocomplete="current-password" required />
        <label class="flex min-h-11 items-center gap-2.5 text-sm"><input type="checkbox" name="remember" value="1" class="size-4.5 accent-brand-700">Ingat saya di perangkat ini</label>
        <button class="btn btn-primary">Masuk</button>

        @if (app()->isLocal())
            <div class="mt-2 rounded-2xl bg-brand-50 p-4">
                <p class="text-sm font-semibold">Coba dengan akun demo</p>
                <div class="mt-3 grid grid-cols-3 gap-2">
                    @foreach (['dina' => 'Dina', 'raka' => 'Raka', 'admin' => 'Admin'] as $account => $name)
                        <button type="button" class="btn btn-line px-2"
                            @click="$refs.form.email.value = '{{ $account }}@dompetku.test'; $refs.form.password.value = 'password'; $refs.form.requestSubmit()">{{ $name }}</button>
                    @endforeach
                </div>
            </div>
        @endif
    </form>

    <p class="mt-6 text-center text-sm text-muted">Belum punya akun? <a class="link" href="{{ route('register') }}">Daftar</a></p>
    <p class="mt-2 text-center text-xs text-muted">Lupa kata sandi? Minta admin mengatur ulang.</p>
</x-layouts.guest>

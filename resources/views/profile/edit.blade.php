<x-layouts.app :title="$user->isAdmin() ? 'Akun admin' : 'Profil'" :fab="false">
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 lg:items-start">
        <section class="card p-5 sm:p-6">
            <h2 class="h2">Edit profil</h2>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-4 grid grid-cols-1 gap-4">
                @csrf @method('PUT')
                <div class="flex items-center gap-4" x-data="{ file: '' }">
                    <x-avatar :user="$user" size="size-18 text-xl" />
                    <div class="min-w-0">
                        <label class="btn btn-soft cursor-pointer has-focus-visible:outline-3 has-focus-visible:outline-brand-300"><x-icon name="camera" />Ganti foto<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="file = $event.target.files[0]?.name ?? ''"></label>
                        <p class="mt-1.5 truncate text-xs text-muted" x-text="file || 'JPG, PNG, atau WebP, maksimal 2 MB'"></p>
                        @error('photo')<p class="mt-1 text-sm text-bad">{{ $message }}</p>@enderror
                    </div>
                </div>
                <x-field label="Nama lengkap" name="name" :value="$user->name" maxlength="80" autocomplete="name" required />
                <x-field label="Email" name="email" type="email" :value="$user->email" autocomplete="email" required />
                @if (! $user->isAdmin())
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-field label="Kampus (opsional)" name="campus" :value="$user->campus" maxlength="80" />
                        <x-field label="Program studi (opsional)" name="major" :value="$user->major" maxlength="80" />
                    </div>
                @endif
                <button class="btn btn-primary mt-1 sm:justify-self-start">Simpan profil</button>
            </form>
        </section>

        <div class="grid grid-cols-1 gap-5">
            @if (! $user->isAdmin())
                <section class="card scroll-mt-4 p-5 sm:p-6" id="dompet">
                    <div class="flex items-center justify-between"><h2 class="h2">Dompet</h2><button type="button" class="btn btn-soft min-h-10" data-open="new-wallet"><x-icon name="plus" class="size-4" />Tambah</button></div>
                    <ul class="mt-3 divide-y divide-brand-50">
                        @foreach ($wallets as $wallet)
                            <li class="flex items-center gap-3 py-3">
                                <span class="inline-flex size-10 items-center justify-center rounded-xl bg-brand-50 text-accent"><x-icon :name="$wallet->icon()" /></span>
                                <span class="min-w-0 flex-1"><span class="block truncate text-sm font-semibold">{{ $wallet->name }}</span><span class="text-xs text-muted">{{ $wallet->kindLabel() }}</span></span>
                                <span class="text-sm font-semibold tabular-nums {{ $wallet->balance < 0 ? 'text-bad' : '' }}">{{ rupiah($wallet->balance) }}</span>
                                <button type="button" class="icon-btn -mr-2" data-open="wallet-{{ $wallet->id }}" aria-label="Ubah {{ $wallet->name }}"><x-icon name="pencil" class="size-4.5" /></button>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section class="card p-5 sm:p-6" x-data="{ choice: theme.get() }" @theme-changed.window="choice = $event.detail">
                <fieldset>
                    <legend class="h2">Tampilan</legend>
                    <div class="mt-3 grid grid-cols-3 gap-2">
                        @foreach (['light' => ['sun', 'Terang'], 'dark' => ['moon', 'Gelap'], 'system' => ['monitor', 'Ikuti perangkat']] as $value => [$icon, $label])
                            <label class="flex flex-col items-center gap-2 rounded-xl border border-brand-100 px-2 py-3 text-center text-xs font-medium text-muted hover:bg-brand-25 has-checked:border-brand-500 has-checked:bg-brand-50 has-checked:text-accent has-focus-visible:outline-3 has-focus-visible:outline-brand-300">
                                <input type="radio" name="theme" value="{{ $value }}" class="sr-only" x-model="choice" @change="theme.change($el.value)"><x-icon :name="$icon" />{{ $label }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <p class="mt-3 text-xs text-muted">Pilihan ini disimpan di perangkat ini.</p>
            </section>

            <section class="card p-5 sm:p-6">
                <h2 class="h2">Ganti kata sandi</h2>
                <form method="POST" action="{{ route('profile.password') }}" class="mt-4 grid gap-4">
                    @csrf @method('PUT')
                    <x-field label="Kata sandi saat ini" name="current_password" bag="password" type="password" autocomplete="current-password" required />
                    <x-field label="Kata sandi baru" name="password" bag="password" type="password" autocomplete="new-password" minlength="8" hint="Minimal 8 karakter." required />
                    <x-field label="Ulangi kata sandi baru" name="password_confirmation" bag="password" type="password" autocomplete="new-password" required />
                    <button class="btn btn-line mt-1 sm:justify-self-start">Ganti kata sandi</button>
                </form>
            </section>

            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-danger-soft w-full"><x-icon name="log-out" />Keluar</button></form>
        </div>
    </div>

    @if (! $user->isAdmin())
        <x-dialog id="new-wallet" title="Tambah dompet" :open="$errors->getBag('wallet')->any()">
            <form method="POST" action="{{ route('wallets.store') }}" class="grid gap-4">
                @csrf
                <x-field label="Nama dompet" name="name" bag="wallet" maxlength="40" placeholder="Misalnya GoPay" required />
                <x-field label="Jenis" name="kind" bag="wallet" :options="\App\Models\Wallet::KINDS" />
                <x-field label="Saldo saat ini" name="initial_balance" bag="wallet" money placeholder="0" />
                <button class="btn btn-primary mt-1">Tambah dompet</button>
            </form>
        </x-dialog>
        @foreach ($wallets as $wallet)
            <x-dialog :id="'wallet-'.$wallet->id" title="Ubah dompet" :open="$errors->getBag('wallet'.$wallet->id)->any()">
                <form method="POST" action="{{ route('wallets.update', $wallet) }}" class="grid gap-4">
                    @csrf @method('PUT')
                    <x-field label="Nama dompet" name="name" :bag="'wallet'.$wallet->id" :value="$wallet->name" maxlength="40" required />
                    <x-field label="Jenis" name="kind" :bag="'wallet'.$wallet->id" :value="$wallet->kind" :options="\App\Models\Wallet::KINDS" />
                    <x-field label="Saldo awal" name="initial_balance" :bag="'wallet'.$wallet->id" :value="$wallet->initial_balance" money hint="Isi dompet sebelum transaksi pertama dicatat." />
                    <div class="mt-1 grid grid-cols-2 gap-3">
                        <button type="button" class="btn btn-danger-soft" data-open="delete-wallet-{{ $wallet->id }}">Hapus dompet</button>
                        <button class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </x-dialog>
            <x-confirm :id="'delete-wallet-'.$wallet->id" :title="'Hapus '.$wallet->name.'?'" :action="route('wallets.destroy', $wallet)" button="Hapus">Hanya dompet yang belum dipakai mencatat yang bisa dihapus.</x-confirm>
        @endforeach
    @endif
</x-layouts.app>

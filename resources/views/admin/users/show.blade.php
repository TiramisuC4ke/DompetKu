<x-layouts.app title="Detail pengguna" :back="route('admin.users.index')">
    <div class="mx-auto grid max-w-3xl grid-cols-1 gap-5">
        @if (session('temporary_password'))
            <div class="rounded-2xl border border-brand-300 bg-brand-50 p-5" role="status">
                <p class="font-semibold">Kata sandi sementara untuk {{ $member->name }}</p>
                <p class="mt-2 select-all font-mono text-2xl font-bold tracking-wider text-accent">{{ session('temporary_password') }}</p>
                <p class="mt-2 text-sm text-muted">Hanya tampil sekali. Sampaikan langsung ke pengguna dan minta segera menggantinya di Profil.</p>
            </div>
        @endif
        <section class="card p-5 sm:p-6">
            <div class="flex items-center gap-4"><x-avatar :user="$member" size="size-16 text-lg" /><div class="min-w-0 flex-1"><h2 class="truncate text-lg font-semibold">{{ $member->name }}</h2><p class="truncate text-sm text-muted">{{ $member->email }}</p></div><x-user-status :user="$member" /></div>
            <dl class="mt-6 grid gap-x-8 text-sm sm:grid-cols-2">
                @foreach (['Kampus' => $member->campus ?: 'Belum diisi', 'Program studi' => $member->major ?: 'Belum diisi', 'Bergabung' => $member->created_at->translatedFormat('j F Y'), 'Terakhir mencatat' => $lastRecorded?->translatedFormat('j F Y') ?? 'Belum pernah', 'Transaksi' => $member->transactions_count, 'Dompet' => $member->wallets_count, 'Target tabungan' => $member->savings_goals_count, 'Budget dibuat' => $member->budgets_count] as $term => $value)
                    <div class="flex justify-between gap-4 border-b border-brand-50 py-3"><dt class="text-muted">{{ $term }}</dt><dd class="text-right font-medium">{{ $value }}</dd></div>
                @endforeach
            </dl>
            <p class="mt-4 text-xs text-muted">Nominal dan isi catatan tidak ditampilkan demi privasi pengguna.</p>
        </section>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <button type="button" class="btn btn-line" data-open="reset-password"><x-icon name="key-round" />Atur ulang kata sandi</button>
            <button type="button" class="btn {{ $member->is_active ? 'btn-danger-soft' : 'btn-primary' }}" data-open="toggle-user"><x-icon name="power" />{{ $member->is_active ? 'Nonaktifkan akun' : 'Aktifkan akun' }}</button>
        </div>
    </div>
    <x-confirm id="reset-password" title="Atur ulang kata sandi?" method="PUT" :danger="false" :action="route('admin.users.password', $member)" button="Atur ulang">Kata sandi lama {{ $member->name }} tidak berlaku lagi dan semua perangkatnya akan keluar.</x-confirm>
    <x-confirm id="toggle-user" :title="$member->is_active ? 'Nonaktifkan akun ini?' : 'Aktifkan akun ini?'" method="PUT" :danger="$member->is_active" :action="route('admin.users.toggle', $member)" :button="$member->is_active ? 'Nonaktifkan' : 'Aktifkan'">{{ $member->is_active ? $member->name.' langsung keluar dan tidak bisa masuk. Datanya tetap tersimpan.' : $member->name.' bisa masuk dan mencatat lagi.' }}</x-confirm>
</x-layouts.app>

<x-layouts.app title="Kelola pengguna">
    <form method="GET" class="flex flex-col gap-3 sm:flex-row" role="search">
        <div class="relative flex-1"><label for="q" class="sr-only">Cari pengguna</label><x-icon name="search" class="pointer-events-none absolute left-3.5 top-3 text-muted" /><input id="q" name="q" type="search" value="{{ $q }}" placeholder="Cari nama, email, atau kampus" class="input pl-11"></div>
        <select name="status" class="input sm:w-44" aria-label="Status" onchange="this.form.requestSubmit()"><option value="">Semua status</option><option value="aktif" @selected($status === 'aktif')>Aktif</option><option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option></select>
        <button class="btn btn-soft">Cari</button>
    </form>
    @if ($users->isEmpty())
        <div class="card mt-5"><x-empty icon="users" title="Tidak ada pengguna yang cocok">Periksa ejaannya atau hapus filter.<x-slot:action><a class="btn btn-soft" href="{{ route('admin.users.index') }}">Hapus filter</a></x-slot:action></x-empty></div>
    @else
        <p class="mt-5 text-sm text-muted">{{ $users->total() }} pengguna</p>
        <div class="card mt-3 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="border-b border-brand-100 bg-brand-25 text-left text-xs text-muted"><tr><th class="px-4 py-3 font-medium sm:px-6">Pengguna</th><th class="hidden px-4 font-medium md:table-cell">Kampus</th><th class="hidden px-4 text-right font-medium md:table-cell">Transaksi</th><th class="hidden px-4 font-medium lg:table-cell">Bergabung</th><th class="px-4 font-medium sm:px-6">Status</th></tr></thead>
                <tbody class="divide-y divide-brand-50">
                    @foreach ($users as $member)
                        <tr class="relative hover:bg-brand-25">
                            <td class="max-w-0 px-4 py-3 sm:px-6 md:max-w-none"><div class="flex items-center gap-3"><x-avatar :user="$member" size="size-10 text-sm" /><div class="min-w-0"><a href="{{ route('admin.users.show', $member) }}" class="block truncate font-semibold after:absolute after:inset-0">{{ $member->name }}</a><span class="block truncate text-xs text-muted">{{ $member->email }}</span></div></div></td>
                            <td class="hidden px-4 text-muted md:table-cell">{{ $member->campus ?: 'Belum diisi' }}</td>
                            <td class="hidden px-4 text-right tabular-nums md:table-cell">{{ $member->transactions_count }}</td>
                            <td class="hidden whitespace-nowrap px-4 text-muted lg:table-cell">{{ $member->created_at->translatedFormat('j M Y') }}</td>
                            <td class="w-px px-4 sm:px-6"><x-user-status :user="$member" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pager :items="$users" />
    @endif
</x-layouts.app>

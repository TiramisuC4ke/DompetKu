<x-layouts.app title="Notifikasi" :back="route('home')">
    <div class="mx-auto max-w-2xl">
        @if ($notifications->isEmpty())
            <div class="card"><x-empty icon="bell" title="Belum ada notifikasi">Kamu akan diingatkan di sini saat budget mulai menipis.</x-empty></div>
        @else
            @if ($notifications->contains(fn ($n) => $n->unread()))
                <form method="POST" action="{{ route('notifications.read') }}" class="mb-3 text-right">@csrf<button class="btn btn-soft min-h-10"><x-icon name="check" class="size-4" />Tandai sudah dibaca</button></form>
            @endif
            <ul class="card divide-y divide-brand-50 overflow-hidden">
                @foreach ($notifications as $notification)
                    <li class="{{ $notification->unread() ? 'bg-brand-25' : '' }}">
                        <a href="{{ route('budgets.index', ['bulan' => $notification->data['month']]) }}" class="flex items-start gap-3 p-4 hover:bg-brand-50">
                            <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-warn-soft text-warn"><x-icon :name="$notification->data['icon']" /></span>
                            <span class="min-w-0 flex-1"><span class="block text-sm font-semibold">{{ $notification->data['title'] }}</span><span class="block text-sm text-muted">{{ $notification->data['body'] }}</span><span class="mt-1 block text-xs text-muted">{{ $notification->created_at->translatedFormat('j F Y, H.i') }}</span></span>
                            @if ($notification->unread())<span class="badge bg-brand-700 text-white">Baru</span>@endif
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-layouts.app>

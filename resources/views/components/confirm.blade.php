@props(['id', 'title', 'action', 'button', 'method' => 'DELETE', 'danger' => true])
<x-dialog :id="$id" :title="$title">
    <p class="text-sm text-muted">{{ $slot }}</p>
    <form method="POST" action="{{ $action }}" class="mt-6 grid grid-cols-2 gap-3">
        @csrf @method($method)
        <button type="button" class="btn btn-soft" data-close>Batal</button>
        <button class="btn {{ $danger ? 'btn-danger' : 'btn-primary' }}">{{ $button }}</button>
    </form>
</x-dialog>

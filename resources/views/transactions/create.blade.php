<x-layouts.app title="Tambah transaksi" :back="route('home')">
    <div class="card mx-auto max-w-lg p-5 sm:p-6">@include('transactions._form', ['transaction' => null])</div>
</x-layouts.app>

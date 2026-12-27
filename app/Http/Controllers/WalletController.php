<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class WalletController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->user()->wallets()->create($this->validateWallet($request, 'wallet'));

        return $this->back('Dompet ditambahkan.');
    }

    public function update(Request $request, Wallet $wallet): RedirectResponse
    {
        Gate::authorize('own', $wallet);
        $wallet->update($this->validateWallet($request, "wallet{$wallet->id}"));

        return $this->back('Dompet diperbarui.');
    }

    public function destroy(Request $request, Wallet $wallet): RedirectResponse
    {
        Gate::authorize('own', $wallet);

        if ($wallet->transactions()->exists() || $wallet->deposits()->exists()) {
            return $this->back("{$wallet->name} masih dipakai di catatanmu, jadi tidak bisa dihapus.", 'warning');
        }

        if ($request->user()->wallets()->count() === 1) {
            return $this->back('Sisakan minimal satu dompet untuk mencatat transaksi.', 'warning');
        }

        $wallet->delete();

        return $this->back('Dompet dihapus.');
    }

    private function back(string $message, string $kind = 'status'): RedirectResponse
    {
        return redirect()->to(route('profile').'#dompet')->with($kind, $message);
    }

    private function validateWallet(Request $request, string $bag): array
    {
        $request->merge(['initial_balance' => parse_rupiah($request->input('initial_balance') ?: '0')]);

        return $request->validateWithBag($bag, [
            'name' => ['required', 'string', 'max:40'],
            'kind' => ['required', Rule::in(array_keys(Wallet::KINDS))],
            'initial_balance' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ]);
    }
}

<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Policies\OwnerPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Date::use(CarbonImmutable::class);

        foreach ([Transaction::class, Wallet::class, SavingsGoal::class] as $model) {
            Gate::policy($model, OwnerPolicy::class);
        }

        // Form transaksi muncul di semua halaman user, jadi pilihannya diisi di satu tempat.
        View::composer('transactions._form', function ($view) {
            $user = Auth::user();
            $current = $view->getData()['transaction'] ?? null;

            $view->with([
                'formCategories' => Category::query()
                    ->where(fn ($q) => $q->active()->when($current, fn ($q) => $q->orWhere('id', $current->category_id)))
                    ->ordered()->get()->groupBy('type'),
                'formWallets' => $user->wallets()->orderBy('id')->get(),
                'lastWalletId' => $user->transactions()->latest('id')->value('wallet_id'),
            ]);
        });
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\View;

/** Admin hanya melihat jumlah, bukan nominal atau isi catatan pribadi pengguna. */
class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $month = now()->startOfMonth();
        $users = User::where('role', 'user');

        $registrations = collect(range(5, 0))->map(function (int $back) use ($month, $users) {
            $target = $month->subMonthsNoOverflow($back);

            return (object) [
                'month' => $target,
                'count' => (clone $users)->whereBetween('created_at', [$target, $target->endOfMonth()])->count(),
            ];
        });

        return view('admin.dashboard', [
            'userCount' => (clone $users)->count(),
            'newCount' => $registrations->last()->count,
            'recordingCount' => (clone $users)->where('is_active', true)
                ->whereHas('transactions', fn ($q) => $q->where('created_at', '>=', now()->subDays(30)))->count(),
            'inactiveCount' => (clone $users)->where('is_active', false)->count(),
            'transactionCount' => Transaction::inMonth($month)->count(),
            'registrations' => $registrations,
            'popular' => Category::where('type', 'expense')
                ->withCount(['transactions' => fn ($q) => $q->inMonth($month)])
                ->orderByDesc('transactions_count')->orderBy('position')->limit(6)->get()
                ->where('transactions_count', '>', 0)->values(),
            'latest' => (clone $users)->latest()->latest('id')->limit(5)->get(),
        ]);
    }
}

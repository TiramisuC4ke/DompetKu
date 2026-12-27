<?php

namespace App\Http\Controllers;

use App\Services\FinanceSummary;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request, FinanceSummary $summary): View
    {
        $user = $request->user();
        $month = CarbonImmutable::now()->startOfMonth();
        $wallets = $summary->wallets($user);
        $budgets = $summary->budgets($user, $month);

        return view('home', [
            'wallets' => $wallets,
            'balance' => $wallets->sum('balance'),
            'totals' => $summary->totals($user, $month),
            'budgets' => $budgets,
            'daily' => $summary->dailyAllowance($budgets),
            'recent' => $user->transactions()->with(['category', 'wallet'])->latest('date')->latest('id')->limit(6)->get(),
            'goals' => $user->savingsGoals()->with('deposits')->oldest('id')->get(),
        ]);
    }
}

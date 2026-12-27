<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\User;
use App\Notifications\BudgetLow;
use Carbon\CarbonImmutable;

class BudgetAlert
{
    public function __construct(private FinanceSummary $summary) {}

    /** Ambil budget kategori ini, dan kirim peringatan satu kali bila sisanya sudah menyentuh ambang. */
    public function check(User $user, int $categoryId, CarbonImmutable $month): ?Budget
    {
        $budget = $this->summary->budgets($user, $month)->firstWhere('category_id', $categoryId);

        if ($budget && $budget->isLow() && $budget->alerted_at === null) {
            $user->notify(new BudgetLow($budget));
            $budget->update(['alerted_at' => now()]);
        }

        return $budget;
    }
}

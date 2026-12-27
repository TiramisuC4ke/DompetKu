<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Category;
use App\Models\SavingsDeposit;
use App\Models\User;
use App\Models\Wallet;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** Semua perhitungan keuangan. Dipakai Beranda, Budget, Laporan, dan PDF agar angkanya selalu sama. */
class FinanceSummary
{
    /** @return Collection<int, Wallet> */
    public function wallets(User $user): Collection
    {
        return $user->wallets()->withBalance()->orderBy('id')->get();
    }

    /** @return array{income: int, expense: int, saved: int, left: int} */
    public function totals(User $user, CarbonImmutable $month): array
    {
        $sums = $user->transactions()->inMonth($month)
            ->selectRaw('type, sum(amount) as total')->groupBy('type')->pluck('total', 'type');

        $saved = (int) SavingsDeposit::whereHas('goal', fn ($q) => $q->where('user_id', $user->id))
            ->whereBetween('date', [$month->startOfMonth(), $month->endOfMonth()])->sum('amount');

        $income = (int) ($sums['income'] ?? 0);
        $expense = (int) ($sums['expense'] ?? 0);

        return ['income' => $income, 'expense' => $expense, 'saved' => $saved, 'left' => $income - $expense - $saved];
    }

    /** @return Collection<int, Budget> */
    public function budgets(User $user, CarbonImmutable $month): Collection
    {
        $spent = $this->expenseByCategory($user, $month->startOfMonth(), $month->endOfMonth());

        return $user->budgets()->with('category')->where('month', $month->format('Y-m'))->get()
            ->each(function (Budget $budget) use ($spent) {
                $budget->spent = (int) ($spent[$budget->category_id] ?? 0);
            })
            ->sortBy(fn (Budget $budget) => [$budget->category->position, $budget->category_id])->values();
    }

    /**
     * Sisa budget dibagi sisa hari, termasuk hari ini. Budget tanpa peringatan dianggap
     * biaya tetap (misalnya kos), jadi tidak ikut dihitung sebagai jatah harian.
     */
    public function dailyAllowance(Collection $budgets): ?int
    {
        $flexible = $budgets->whereNotNull('alert_percent');

        if ($flexible->isEmpty()) {
            return null;
        }

        $today = CarbonImmutable::now();

        return intdiv(
            (int) $flexible->sum(fn (Budget $budget) => max(0, $budget->remaining())),
            $today->daysInMonth - $today->day + 1,
        );
    }

    /**
     * Pengeluaran per kategori beserta perubahannya dari bulan sebelumnya. Untuk bulan yang
     * masih berjalan, pembandingnya hanya sampai tanggal yang sama supaya adil.
     *
     * @return array{rows: Collection, total: int, compared_to: string}
     */
    public function categoryReport(User $user, CarbonImmutable $month): array
    {
        $now = CarbonImmutable::now();
        $isCurrent = $month->isSameMonth($now);
        $previous = $month->subMonthNoOverflow()->startOfMonth();
        $previousEnd = $isCurrent && $now->day < $previous->daysInMonth
            ? $previous->setDay($now->day)->endOfDay()
            : $previous->endOfMonth();

        $current = $this->expenseByCategory($user, $month->startOfMonth(), $month->endOfMonth());
        $before = $this->expenseByCategory($user, $previous, $previousEnd);
        $total = (int) $current->sum();

        $rows = Category::whereIn('id', $current->keys())->get()
            ->map(function (Category $category) use ($current, $before, $total) {
                $amount = (int) $current[$category->id];
                $old = (int) ($before[$category->id] ?? 0);

                return (object) [
                    'category' => $category,
                    'amount' => $amount,
                    'share' => (int) round($amount / $total * 100),
                    'previous' => $old,
                    'change' => $old > 0 ? (int) round(($amount - $old) / $old * 100) : null,
                ];
            })
            ->sortByDesc('amount')->values();

        return [
            'rows' => $rows,
            'total' => $total,
            'compared_to' => $previousEnd->isLastOfMonth()
                ? $previous->translatedFormat('F Y')
                : '1–'.$previousEnd->translatedFormat('j F Y'),
        ];
    }

    /** @return Collection<int, object{month: CarbonImmutable, income: int, expense: int}> */
    public function trend(User $user, CarbonImmutable $month, int $count = 3): Collection
    {
        return collect(range($count - 1, 0))->map(function (int $back) use ($user, $month) {
            $target = $month->startOfMonth()->subMonthsNoOverflow($back);
            $totals = $this->totals($user, $target);

            return (object) ['month' => $target, 'income' => $totals['income'], 'expense' => $totals['expense']];
        });
    }

    /** @return Collection<int, int> total per category_id */
    private function expenseByCategory(User $user, CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        return $user->transactions()->where('type', 'expense')->whereBetween('date', [$from, $to])
            ->selectRaw('category_id, sum(amount) as total')->groupBy('category_id')->pluck('total', 'category_id');
    }
}

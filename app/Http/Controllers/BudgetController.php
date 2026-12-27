<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\BudgetAlert;
use App\Services\FinanceSummary;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BudgetController extends Controller
{
    private const ALERT_OPTIONS = [10, 20, 30, 50];

    public function __construct(private FinanceSummary $summary) {}

    public function index(Request $request): View
    {
        $month = $this->month($request);
        $budgets = $this->summary->budgets($request->user(), $month);

        return view('budgets.index', [
            'month' => $month,
            'isCurrent' => $month->isSameMonth(now()),
            'canGoNext' => $month->lt($this->lastMonth()),
            'budgets' => $budgets,
            'limit' => $budgets->sum('limit'),
            'spent' => $budgets->sum(fn ($budget) => $budget->spent),
            'daily' => $month->isSameMonth(now()) ? $this->summary->dailyAllowance($budgets) : null,
        ]);
    }

    public function edit(Request $request): View
    {
        $user = $request->user();
        $month = $this->month($request);
        $existing = $user->budgets()->where('month', $month->format('Y-m'))->get()->keyBy('category_id');
        $copied = false;

        // Belum ada budget bulan ini: isi awal form dengan budget terakhir supaya tinggal disesuaikan.
        if ($existing->isEmpty()) {
            $last = $user->budgets()->where('month', '<', $month->format('Y-m'))->max('month');
            $existing = $user->budgets()->where('month', $last)->get()->keyBy('category_id');
            $copied = $existing->isNotEmpty();
        }

        return view('budgets.edit', [
            'month' => $month,
            'categories' => $this->categories($existing->keys()->all()),
            'existing' => $existing,
            'copied' => $copied,
            'income' => $this->summary->totals($user, $month)['income'],
            'alertOptions' => self::ALERT_OPTIONS,
        ]);
    }

    public function update(Request $request, BudgetAlert $alert): RedirectResponse
    {
        $user = $request->user();
        $month = $this->month($request);
        $request->merge(['limits' => array_map(parse_rupiah(...), (array) $request->input('limits'))]);

        $data = $request->validate([
            'limits' => ['required', 'array'],
            'limits.*' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'alerts' => ['array'],
            'alerts.*' => ['nullable', 'integer', Rule::in(self::ALERT_OPTIONS)],
        ]);

        $saved = $user->budgets()->where('month', $month->format('Y-m'))->get()->keyBy('category_id');

        DB::transaction(function () use ($user, $month, $data, $saved, $alert) {
            foreach ($this->categories($saved->keys()->all()) as $category) {
                $limit = (int) ($data['limits'][$category->id] ?? 0);

                if ($limit === 0) {
                    $saved->get($category->id)?->delete();

                    continue;
                }

                $budget = $user->budgets()->firstOrNew(['category_id' => $category->id, 'month' => $month->format('Y-m')]);
                $budget->fill(['limit' => $limit, 'alert_percent' => $data['alerts'][$category->id] ?? null]);

                // Batas atau ambang diubah berarti rencana baru, jadi peringatan boleh dikirim lagi.
                if ($budget->isDirty(['limit', 'alert_percent'])) {
                    $budget->alerted_at = null;
                }

                $budget->save();
                $alert->check($user, $category->id, $month);
            }
        });

        return redirect()->route('budgets.index', ['bulan' => $month->format('Y-m')])
            ->with('status', 'Budget '.$month->translatedFormat('F').' tersimpan.');
    }

    private function categories(array $alsoIds)
    {
        return Category::where('type', 'expense')
            ->where(fn ($q) => $q->active()->orWhereIn('id', $alsoIds))->ordered()->get();
    }

    private function month(Request $request): CarbonImmutable
    {
        return month_from($request->input('bulan'), $this->lastMonth());
    }

    /** Budget boleh disiapkan sampai satu bulan ke depan. */
    private function lastMonth(): CarbonImmutable
    {
        return CarbonImmutable::now()->startOfMonth()->addMonth();
    }
}

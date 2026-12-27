<?php

namespace App\Http\Controllers;

use App\Models\SavingsDeposit;
use App\Models\SavingsGoal;
use App\Services\FinanceSummary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SavingsController extends Controller
{
    public function __construct(private FinanceSummary $summary) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $suggested = parse_rupiah($request->query('setor'));

        return view('savings.index', [
            'goals' => $user->savingsGoals()
                ->with(['deposits' => fn ($q) => $q->with('wallet')->latest('date')->latest('id')])->oldest('id')->get(),
            'wallets' => $this->summary->wallets($user),
            'suggested' => is_int($suggested) && $suggested > 0 ? $suggested : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateGoal($request, 'goal');
        $request->user()->savingsGoals()->create($data);

        return redirect()->route('savings.index')->with('status', "Target {$data['name']} dibuat.");
    }

    public function update(Request $request, SavingsGoal $goal): RedirectResponse
    {
        Gate::authorize('own', $goal);
        $goal->update($this->validateGoal($request, "goal{$goal->id}"));

        return redirect()->route('savings.index')->with('status', 'Target diperbarui.');
    }

    public function destroy(SavingsGoal $goal): RedirectResponse
    {
        Gate::authorize('own', $goal);
        $goal->delete();

        return redirect()->route('savings.index')->with('status', 'Target dihapus. Setorannya kembali ke dompet asal.');
    }

    public function deposit(Request $request, SavingsGoal $goal): RedirectResponse
    {
        Gate::authorize('own', $goal);

        $wallets = $this->summary->wallets($request->user())->keyBy('id');
        $input = ['amount' => parse_rupiah($request->input('amount')), 'wallet_id' => $request->input('wallet_id')];

        $data = Validator::make($input, [
            'wallet_id' => ['required', Rule::in($wallets->keys()->all())],
            'amount' => ['bail', 'required', 'integer', 'min:1', function ($attribute, $value, $fail) use ($wallets, $input) {
                $wallet = $wallets->get((int) $input['wallet_id']);

                if ($wallet && $value > $wallet->balance) {
                    $fail("Saldo {$wallet->name} hanya ".rupiah($wallet->balance).'. Kurangi jumlahnya atau pilih dompet lain.');
                }
            }],
        ])->validateWithBag("deposit{$goal->id}");

        $goal->deposits()->create([...$data, 'date' => now()->startOfDay()]);
        $percent = $goal->load('deposits')->percent();

        return redirect()->route('savings.index')->with('status', $percent >= 100
            ? "Target {$goal->name} tercapai. Selamat!"
            : "Setoran masuk. {$goal->name} sekarang {$percent}% tercapai.");
    }

    public function cancelDeposit(SavingsGoal $goal, SavingsDeposit $deposit): RedirectResponse
    {
        Gate::authorize('own', $goal);
        $deposit->delete();

        return redirect()->route('savings.index')
            ->with('status', 'Setoran dibatalkan. '.rupiah($deposit->amount).' kembali ke dompet.');
    }

    private function validateGoal(Request $request, string $bag): array
    {
        $request->merge(['target' => parse_rupiah($request->input('target'))]);

        return $request->validateWithBag($bag, [
            'name' => ['required', 'string', 'max:40'],
            'target' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'due_date' => ['nullable', 'date_format:Y-m-d', 'after:2000-01-01'],
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Services\BudgetAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = [
            'q' => trim((string) $request->string('q')),
            'jenis' => in_array($request->query('jenis'), ['income', 'expense'], true) ? $request->query('jenis') : null,
            'kategori' => $request->integer('kategori') ?: null,
            'bulan' => $request->filled('bulan') ? month_from($request->query('bulan'))->format('Y-m') : null,
        ];

        $query = $user->transactions()
            ->when($filters['jenis'], fn ($q, $type) => $q->where('type', $type))
            ->when($filters['kategori'], fn ($q, $id) => $q->where('category_id', $id))
            ->when($filters['bulan'], fn ($q, $month) => $q->inMonth(month_from($month)))
            ->when($filters['q'] !== '', fn ($q) => $q->where(fn ($q) => $q
                ->whereLike('note', '%'.$filters['q'].'%')
                ->orWhereHas('category', fn ($q) => $q->whereLike('name', '%'.$filters['q'].'%'))));

        $firstDate = $user->transactions()->min('date');

        return view('transactions.index', [
            'filters' => $filters,
            'sums' => (clone $query)->selectRaw('type, sum(amount) as total')->groupBy('type')->pluck('total', 'type'),
            'transactions' => $query->with(['category', 'wallet'])->latest('date')->latest('id')
                ->paginate(25)->withQueryString(),
            'categories' => Category::ordered()->get()->groupBy('type'),
            'months' => $this->monthsSince($firstDate),
            'hasAny' => $firstDate !== null,
        ]);
    }

    public function create(): View
    {
        return view('transactions.create');
    }

    public function store(TransactionRequest $request, BudgetAlert $alert): RedirectResponse
    {
        $transaction = $request->user()->transactions()->create($request->validated());

        return $this->backFromForm()->with($this->feedback($transaction, $alert, 'Tersimpan.'));
    }

    public function show(Transaction $transaction): View
    {
        Gate::authorize('own', $transaction);

        return view('transactions.show', ['transaction' => $transaction->load(['category', 'wallet'])]);
    }

    public function update(TransactionRequest $request, Transaction $transaction, BudgetAlert $alert): RedirectResponse
    {
        Gate::authorize('own', $transaction);
        $transaction->update($request->validated());

        return redirect()->route('transactions.show', $transaction)
            ->with($this->feedback($transaction, $alert, 'Perubahan tersimpan.'));
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        Gate::authorize('own', $transaction);
        $transaction->delete();

        return redirect()->route('transactions.index')->with('status', 'Transaksi dihapus. Saldo sudah disesuaikan.');
    }

    /** Pesan setelah menyimpan, sekaligus memberi tahu sisa budget kategorinya. */
    private function feedback(Transaction $transaction, BudgetAlert $alert, string $message): array
    {
        if ($transaction->isIncome()) {
            return ['status' => $message.' Saldo bertambah '.rupiah($transaction->amount).'.'];
        }

        $budget = $alert->check($transaction->user, $transaction->category_id, $transaction->date->startOfMonth());

        if (! $budget) {
            return ['status' => $message];
        }

        $name = $budget->category->name;

        return match ($budget->status()) {
            'over' => ['warning' => "{$message} Budget {$name} lewat ".rupiah(-$budget->remaining()).'.'],
            'low' => ['warning' => "{$message} Budget {$name} menipis, sisa ".rupiah($budget->remaining()).'.'],
            default => ['status' => "{$message} Sisa budget {$name} ".rupiah($budget->remaining()).'.'],
        };
    }

    /** Dari lembar "+", pengguna tetap di halaman yang sama. Dari halaman form, kembali ke Beranda. */
    private function backFromForm(): RedirectResponse
    {
        return url()->previousPath() === route('transactions.create', absolute: false)
            ? redirect()->route('home')
            : redirect()->back(fallback: route('home'));
    }

    private function monthsSince(?string $firstDate): array
    {
        $months = [];
        $month = now()->startOfMonth();
        $first = $firstDate ? $month->parse($firstDate)->startOfMonth() : $month;

        for (; $month->gte($first) && count($months) < 36; $month = $month->subMonth()) {
            $months[$month->format('Y-m')] = $month->translatedFormat('F Y');
        }

        return $months;
    }
}

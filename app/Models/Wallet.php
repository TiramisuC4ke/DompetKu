<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'name', 'kind', 'initial_balance'])]
class Wallet extends Model
{
    public const KINDS = ['cash' => 'Tunai', 'bank' => 'Rekening bank', 'ewallet' => 'E-wallet'];

    public const ICONS = ['cash' => 'banknote', 'bank' => 'landmark', 'ewallet' => 'smartphone'];

    protected function casts(): array
    {
        return ['initial_balance' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(SavingsDeposit::class);
    }

    /** Muat jumlah yang dibutuhkan accessor balance dalam satu query. */
    public function scopeWithBalance(Builder $query): void
    {
        $query
            ->withSum(['transactions as income_sum' => fn ($q) => $q->where('type', 'income')], 'amount')
            ->withSum(['transactions as expense_sum' => fn ($q) => $q->where('type', 'expense')], 'amount')
            ->withSum('deposits as deposit_sum', 'amount');
    }

    /** Saldo = saldo awal + pemasukan − pengeluaran − setoran tabungan. Butuh scope withBalance(). */
    public function getBalanceAttribute(): int
    {
        return $this->initial_balance + (int) $this->income_sum - (int) $this->expense_sum - (int) $this->deposit_sum;
    }

    public function kindLabel(): string
    {
        return self::KINDS[$this->kind];
    }

    public function icon(): string
    {
        return self::ICONS[$this->kind];
    }
}

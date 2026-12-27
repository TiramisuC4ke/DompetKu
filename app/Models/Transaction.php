<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'wallet_id', 'category_id', 'type', 'amount', 'date', 'note'])]
class Transaction extends Model
{
    protected function casts(): array
    {
        return ['date' => 'date', 'amount' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeInMonth(Builder $query, CarbonInterface $month): void
    {
        $query->whereBetween('date', [$month->startOfMonth(), $month->endOfMonth()]);
    }

    public function isIncome(): bool
    {
        return $this->type === 'income';
    }
}

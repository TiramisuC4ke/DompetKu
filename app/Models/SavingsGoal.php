<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'name', 'target', 'due_date'])]
class SavingsGoal extends Model
{
    protected function casts(): array
    {
        return ['target' => 'integer', 'due_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(SavingsDeposit::class);
    }

    public function collected(): int
    {
        return (int) $this->deposits->sum('amount');
    }

    public function remaining(): int
    {
        return max(0, $this->target - $this->collected());
    }

    /** Dibulatkan ke bawah agar 100% hanya muncul saat target benar-benar tercapai. */
    public function percent(): int
    {
        return min(100, intdiv($this->collected() * 100, $this->target));
    }
}

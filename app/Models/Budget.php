<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'category_id', 'month', 'limit', 'alert_percent', 'alerted_at'])]
class Budget extends Model
{
    /** Total pengeluaran kategori ini pada bulannya. Diisi oleh FinanceSummary. */
    public int $spent = 0;

    protected function casts(): array
    {
        return ['limit' => 'integer', 'alert_percent' => 'integer', 'alerted_at' => 'datetime'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function remaining(): int
    {
        return $this->limit - $this->spent;
    }

    public function usedPercent(): int
    {
        return (int) round($this->spent / $this->limit * 100);
    }

    public function isLow(): bool
    {
        return $this->alert_percent !== null
            && $this->remaining() * 100 <= $this->limit * $this->alert_percent;
    }

    /** over = lewat batas, low = menipis, full = pas habis (misalnya kos yang sudah dibayar), ok = aman. */
    public function status(): string
    {
        return match (true) {
            $this->remaining() < 0 => 'over',
            $this->isLow() => 'low',
            $this->remaining() === 0 => 'full',
            default => 'ok',
        };
    }
}

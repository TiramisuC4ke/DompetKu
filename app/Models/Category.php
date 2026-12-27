<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'type', 'icon', 'color', 'position', 'is_active'])]
class Category extends Model
{
    /** Urutan warna sudah diuji agar tetap terbedakan oleh pengguna buta warna. */
    public const COLORS = [
        '#2F80ED' => 'Biru', '#F47230' => 'Oranye', '#00B894' => 'Toska', '#F2A600' => 'Kuning',
        '#EE7FAC' => 'Merah muda', '#008A17' => 'Hijau', '#6A4CE2' => 'Ungu', '#7A8BA8' => 'Abu-abu',
    ];

    public const ICONS = [
        'utensils', 'coffee', 'bed-double', 'bike', 'bus', 'shopping-bag', 'shirt', 'graduation-cap', 'book-open',
        'gamepad-2', 'heart-pulse', 'wifi', 'gift', 'package', 'banknote', 'briefcase', 'laptop', 'coins',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** Variabel CSS untuk warna ini. Nilainya menyesuaikan mode terang dan gelap, lihat app.css. */
    public function cssColor(): string
    {
        return 'var(--cat-'.strtolower(ltrim($this->color, '#')).')';
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }
}

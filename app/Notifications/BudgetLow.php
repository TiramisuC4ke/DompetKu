<?php

namespace App\Notifications;

use App\Models\Budget;
use Illuminate\Notifications\Notification;

class BudgetLow extends Notification
{
    public function __construct(private Budget $budget) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $remaining = $this->budget->remaining();
        $name = $this->budget->category->name;

        return [
            'title' => match (true) {
                $remaining < 0 => "Budget {$name} sudah lewat batas",
                $remaining === 0 => "Budget {$name} sudah habis",
                default => "Budget {$name} tinggal ".max(1, intdiv($remaining * 100, $this->budget->limit)).'%',
            },
            'body' => $remaining < 0
                ? 'Lebih '.rupiah(-$remaining).' dari batas '.rupiah($this->budget->limit).'.'
                : 'Sisa '.rupiah($remaining).' dari '.rupiah($this->budget->limit).'.',
            'month' => $this->budget->month,
            'icon' => $this->budget->category->icon,
        ];
    }
}

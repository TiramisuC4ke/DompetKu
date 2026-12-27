<?php

namespace App\Http\Requests;

use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        // Kantong error terpisah, supaya form tambah hanya terbuka lagi bila form itu yang salah.
        $this->errorBag = $this->route('transaction') ? 'default' : 'transaction';
        $this->merge(['amount' => parse_rupiah($this->input('amount'))]);
    }

    public function rules(): array
    {
        /** @var Transaction|null $current */
        $current = $this->route('transaction');

        return [
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where(function ($query) use ($current) {
                $query->where('type', $this->input('type'))
                    ->where(fn ($q) => $q->where('is_active', true)->orWhere('id', $current?->category_id));
            })],
            'wallet_id' => ['required', Rule::exists('wallets', 'id')->where('user_id', $this->user()->id)],
            'date' => ['required', 'date_format:Y-m-d', 'after:2000-01-01', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:120'],
        ];
    }
}

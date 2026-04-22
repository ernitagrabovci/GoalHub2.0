<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'player_id'            => ['required', 'exists:players,id'],
            'month'                => ['required', 'date'],
            'amount'               => ['required', 'numeric', 'min:0'],
            'discount'             => ['nullable', 'numeric', 'min:0'],
            'discount_note'        => ['nullable', 'string', 'max:255'],
            'due_date'             => ['required', 'date'],
            'payment_method'       => ['required', 'in:cash,bank_transfer,card'],
            'invoice_number'       => ['nullable', 'string', 'max:50'],
            'transaction_number'   => ['nullable', 'string', 'max:100'],
            'authorization_number' => ['nullable', 'string', 'max:100'],
            'notes'                => ['nullable', 'string', 'max:500'],
            'document'             => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }
}

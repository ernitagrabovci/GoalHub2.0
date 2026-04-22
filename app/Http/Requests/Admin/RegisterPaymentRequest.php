<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'paid_at'              => ['required', 'date', 'before_or_equal:today'],
            'method'               => ['required', 'in:cash,bank_transfer,card'],
            'invoice_number'       => ['nullable', 'string', 'max:50'],
            'transaction_number'   => ['nullable', 'string', 'max:100'],
            'authorization_number' => ['nullable', 'string', 'max:100'],
            'document'             => ['nullable', 'file', 'mimes:pdf,jpg,png', 'max:5120'],
        ];
    }
}

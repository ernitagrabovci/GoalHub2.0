<?php

namespace App\Http\Requests\Finance;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'method'               => ['required', 'in:cash,bank_transfer,card'],
            'invoice_number'       => ['nullable', 'string', 'max:50'],
            'transaction_number'   => ['nullable', 'string', 'max:100'],
            'authorization_number' => ['nullable', 'string', 'max:100'],
            'document'             => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'method.required' => 'Metoda e pagesës është e detyrueshme.',
            'method.in'       => 'Metoda e pagesës është e pavlefshme.',
        ];
    }
}

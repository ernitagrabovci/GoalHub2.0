<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'player_id'     => ['required', 'exists:players,id'],
            'month'         => ['required', 'date'],
            'amount'        => ['required', 'numeric', 'min:0'],
            'discount'      => ['nullable', 'numeric', 'min:0'],
            'discount_note' => ['nullable', 'string', 'max:255'],
            'due_date'      => ['required', 'date'],
        ];
    }
}

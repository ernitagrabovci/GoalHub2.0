<?php

namespace App\Http\Requests\Finance;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'player_id' => ['required', 'exists:players,id'],
            'month'     => ['required', 'date_format:Y-m-d'],
            'amount'    => ['required', 'numeric', 'min:0'],
            'due_date'  => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'player_id.required' => 'Lojtari është i detyrueshëm.',
            'player_id.exists'   => 'Lojtari i zgjedhur nuk ekziston.',
            'month.required'     => 'Muaji është i detyrueshëm.',
            'amount.required'    => 'Shuma është e detyrueshme.',
            'due_date.required'  => 'Afati i pagesës është i detyrueshëm.',
        ];
    }
}

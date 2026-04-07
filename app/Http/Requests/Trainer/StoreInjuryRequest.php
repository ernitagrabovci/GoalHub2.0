<?php
namespace App\Http\Requests\Trainer;
use Illuminate\Foundation\Http\FormRequest;
class StoreInjuryRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'player_id'       => ['required', 'exists:players,id'],
            'injury_type'     => ['required', 'string', 'max:100'],
            'occurred_during' => ['required', 'in:training,match,other'],
            'injury_date'     => ['required', 'date', 'before_or_equal:today'],
            'expected_return' => ['nullable', 'date', 'after:injury_date'],
            'status'          => ['required', 'in:injured,rehabilitation'],
            'description'     => ['nullable', 'string', 'max:1000'],
            'treatment'       => ['nullable', 'string', 'max:1000'],
            'notify_admin'    => ['nullable', 'boolean'],
        ];
    }
}

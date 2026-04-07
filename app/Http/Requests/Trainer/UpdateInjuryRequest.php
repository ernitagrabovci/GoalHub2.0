<?php
namespace App\Http\Requests\Trainer;
use Illuminate\Foundation\Http\FormRequest;
class UpdateInjuryRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'injury_type'     => ['required', 'string', 'max:100'],
            'occurred_during' => ['required', 'in:training,match,other'],
            'injury_date'     => ['required', 'date'],
            'expected_return' => ['nullable', 'date'],
            'status'          => ['required', 'in:injured,rehabilitation,recovered'],
            'description'     => ['nullable', 'string', 'max:1000'],
            'treatment'       => ['nullable', 'string', 'max:1000'],
        ];
    }
}

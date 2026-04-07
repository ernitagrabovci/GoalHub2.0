<?php
namespace App\Http\Requests\Trainer;
use Illuminate\Foundation\Http\FormRequest;
class StoreMatchRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'opponent'     => ['required', 'string', 'max:100'],
            'competition'  => ['nullable', 'string', 'max:100', 'exists:competitions,name'],
            'venue'        => ['required', 'in:home,away'],
            'scheduled_at' => ['required', 'date'],
            'transport_at' => ['nullable', 'date'],
            'notes'        => ['nullable', 'string', 'max:1000'],
        ];
    }
}

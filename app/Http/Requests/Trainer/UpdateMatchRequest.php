<?php
namespace App\Http\Requests\Trainer;
use Illuminate\Foundation\Http\FormRequest;
class UpdateMatchRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'opponent'      => ['required', 'string', 'max:100'],
            'competition'   => ['nullable', 'string', 'max:100', 'exists:competitions,name'],
            'venue'         => ['required', 'in:home,away'],
            'scheduled_at'  => ['required', 'date'],
            'transport_at'  => ['nullable', 'date'],
            'goals_for'     => ['nullable', 'integer', 'min:0', 'max:99'],
            'goals_against' => ['nullable', 'integer', 'min:0', 'max:99'],
            'status'        => ['required', 'in:played,cancelled'],
            'notes'         => ['nullable', 'string', 'max:1000'],
        ];
    }
}

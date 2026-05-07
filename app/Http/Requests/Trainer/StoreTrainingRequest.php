<?php
namespace App\Http\Requests\Trainer;
use Illuminate\Foundation\Http\FormRequest;
class StoreTrainingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        if ($this->scheduled_date && $this->scheduled_hour !== null && $this->scheduled_minute !== null) {
            $this->merge([
                'scheduled_at' => $this->scheduled_date . ' '
                    . str_pad($this->scheduled_hour, 2, '0', STR_PAD_LEFT) . ':'
                    . str_pad($this->scheduled_minute, 2, '0', STR_PAD_LEFT),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'type'             => ['required', 'in:tactical,physical,recovery,regular'],
            'field'            => ['nullable', 'string', 'max:100'],
            'training_field_id'=> ['nullable', 'integer', 'exists:training_fields,id'],
            'scheduled_at'     => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:300'],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ];
    }
}

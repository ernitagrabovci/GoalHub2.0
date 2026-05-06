<?php
namespace App\Http\Requests\Trainer;
use Illuminate\Foundation\Http\FormRequest;
class StoreRatingRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'technique'   => ['required', 'numeric', 'min:1', 'max:10'],
            'physical'    => ['required', 'numeric', 'min:1', 'max:10'],
            'tactics'     => ['required', 'numeric', 'min:1', 'max:10'],
            'consistency' => ['required', 'numeric', 'min:1', 'max:10'],
            'teamwork'    => ['required', 'numeric', 'min:1', 'max:10'],
            'comment'      => ['nullable', 'string', 'max:1000'],
            'rated_at'     => ['required', 'date', 'before_or_equal:today'],
            'context_type' => ['nullable', 'string', 'in:general,training,match'],
            'context_id'   => ['nullable', 'integer'],
        ];
    }
}

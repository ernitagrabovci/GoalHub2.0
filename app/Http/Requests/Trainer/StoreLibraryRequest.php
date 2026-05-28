<?php
namespace App\Http\Requests\Trainer;
use Illuminate\Foundation\Http\FormRequest;
class StoreLibraryRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:200'],
            'level'       => ['required', 'in:beginner,intermediate,advanced'],
            'category'    => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'file'           => ['nullable', 'file', 'mimes:mp4,gif,pdf', 'max:51200'],
            'is_shared'      => ['nullable', 'boolean'],
            'shared_team_id' => ['nullable', 'exists:teams,id'],
        ];
    }
}

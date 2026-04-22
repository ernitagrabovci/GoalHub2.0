<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeamRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'       => ['required', 'string', 'max:100'],
            'color_hex'  => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'trainer_id'           => ['nullable', 'exists:users,id'],
            'assistant_trainer_id' => ['nullable', 'exists:users,id'],
            'season'               => ['required', 'string', 'max:20'],
        ];
    }
}

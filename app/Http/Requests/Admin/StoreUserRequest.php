<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'      => ['required', 'in:administrator,trainer,assistant_trainer,technical_staff,parent,financier'],
            'role_label'=> ['nullable', 'string', 'max:100'],
            'team_id'  => ['nullable', 'exists:teams,id'],
            'player_ids'=> ['nullable', 'array'],
            'player_ids.*'=> ['exists:players,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'player_ids.array' => 'Zgjidh të paktën një fëmijë për prindin.',
            'player_ids.*.exists' => 'Njëri nga lojtarët e zgjedhur nuk ekziston.',
        ];
    }
}

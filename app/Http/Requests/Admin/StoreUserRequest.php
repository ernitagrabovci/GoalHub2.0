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
            'role'      => ['required', 'in:administrator,trainer,assistant_trainer,parent,financier'],
            'role_label'=> ['nullable', 'string', 'max:100'],
            'team_id'  => ['nullable', 'exists:teams,id'],
            'player_id'=> ['nullable', 'exists:players,id'],
        ];
    }
}

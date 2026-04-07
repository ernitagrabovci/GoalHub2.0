<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userId = $this->route('user')->id ?? null;
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', "unique:users,email,{$userId}"],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role'      => ['required', 'in:administrator,trainer,assistant_trainer,player,parent,financier'],
            'role_label'=> ['nullable', 'string', 'max:100'],
            'team_id'   => ['nullable', 'exists:teams,id'],
        ];
    }
}

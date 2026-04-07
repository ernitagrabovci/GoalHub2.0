<?php

namespace App\Http\Requests\Player;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'new_password'     => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required'      => 'Fjalëkalimi aktual është i detyrueshëm.',
            'current_password.current_password' => 'Fjalëkalimi aktual është i pasaktë.',
            'new_password.required'          => 'Fjalëkalimi i ri është i detyrueshëm.',
            'new_password.confirmed'         => 'Konfirmimi i fjalëkalimit nuk përputhet.',
            'new_password.min'               => 'Fjalëkalimi duhet të ketë të paktën 8 karaktere.',
        ];
    }
}

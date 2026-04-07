<?php

namespace App\Http\Requests\Guardian;

use Illuminate\Foundation\Http\FormRequest;

class SendMessageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'Mesazhi nuk mund të jetë bosh.',
            'body.max'      => 'Mesazhi nuk mund të kalojë 2000 karaktere.',
        ];
    }
}

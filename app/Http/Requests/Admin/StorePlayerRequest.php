<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePlayerRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'unique:users,email'],
            'password'       => ['required', 'string', 'min:8'],
            'team_id'        => ['required', 'exists:teams,id'],
            'jersey_number'  => ['nullable', 'integer', 'min:1', 'max:99'],
            'position'       => ['required', 'string', 'max:50'],
            'date_of_birth'  => ['nullable', 'date'],
            'nationality'    => ['nullable', 'string', 'max:100'],
            'contract_start' => ['required', 'date', 'after_or_equal:today'],
            'contract_end'   => ['nullable', 'date', 'after:contract_start'],
            'ffk_license'    => ['nullable', 'string', 'max:100'],
            'avatar'                  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'contract_type'           => ['required', 'in:anetare,kontraktual'],
            'monthly_amount'          => ['required', 'numeric', 'min:0'],
            'payment_deadline_days'   => ['required', 'integer', 'min:1', 'max:90'],
            'billing_cycle'           => ['required', 'in:anniversary,calendar_month'],
        ];
    }
}

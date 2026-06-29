<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Client::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'tax_number' => ['nullable', 'string', 'max:120'],
            // Création facultative d'un accès portail pour le client.
            'create_account' => ['nullable', 'boolean'],
            'account_email' => ['nullable', 'required_if:create_account,1', 'email', 'unique:users,email'],
        ];
    }

    public function attributes(): array
    {
        return [
            'company_name' => 'raison sociale',
            'account_email' => 'e-mail du compte',
        ];
    }
}

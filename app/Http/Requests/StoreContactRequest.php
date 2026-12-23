<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'consent' => ['accepted'],
            // Honeypot: campo invisível que só robôs preenchem.
            'website' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('Preencha este campo.'),
            'accepted' => __('Marque a caixa para continuar.'),
            'email' => __('Informe um e-mail válido.'),
            'min' => __('Escreva pelo menos :min caracteres.'),
            'max' => __('Use no máximo :max caracteres.'),
        ];
    }
}

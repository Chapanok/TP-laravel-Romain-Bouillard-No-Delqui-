<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBoatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'                => ['required', 'string', 'max:100'],
            'registration_number' => ['required', 'string', 'max:50', 'unique:boats,registration_number'],
            'type'                => ['required', 'string', 'max:50'],
            'year'                => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'notes'               => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                => 'Le nom du bateau est obligatoire.',
            'registration_number.required' => "Le numéro d'immatriculation est obligatoire.",
            'registration_number.unique'   => 'Ce numéro d\'immatriculation est déjà utilisé.',
            'type.required'                => 'Le type de bateau est obligatoire.',
            'year.integer'                 => "L'année doit être un nombre entier.",
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaintenanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'boat_id'      => ['required', 'exists:boats,id'],
            'title'        => ['required', 'string', 'max:150'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'status'       => ['required', 'in:done,pending,urgent'],
            'performed_at' => ['required', 'date'],
            'next_due_at'  => ['nullable', 'date', 'after:performed_at'],
            'categories'   => ['nullable', 'array'],
            'categories.*' => ['exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'boat_id.required'      => 'Veuillez sélectionner un bateau.',
            'boat_id.exists'        => 'Le bateau sélectionné est invalide.',
            'title.required'        => "Le titre de l'intervention est obligatoire.",
            'status.required'       => 'Le statut est obligatoire.',
            'status.in'             => 'Le statut sélectionné est invalide.',
            'performed_at.required' => "La date d'intervention est obligatoire.",
            'performed_at.date'     => "La date d'intervention est invalide.",
            'next_due_at.after'     => 'La date de prochaine révision doit être postérieure à la date d\'intervention.',
        ];
    }
}

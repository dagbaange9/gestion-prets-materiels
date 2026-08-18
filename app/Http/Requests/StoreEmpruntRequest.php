<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmpruntRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'materiel_id' => ['required', 'uuid', 'exists:materiels,id'],
            'date_prevue_retour' => ['required', 'date', 'after:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_prevue_retour.after' => 'La date prévue de retour doit être postérieure à aujourd\'hui.',
        ];
    }
}
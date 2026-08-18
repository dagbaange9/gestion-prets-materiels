<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterielRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'uuid', 'exists:categories,id'],
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'numero_serie' => ['required', 'string', 'max:255', Rule::unique('materiels', 'numero_serie')->ignore($this->route('materiel'))],
            'quantite_disponible' => ['required', 'integer', 'min:0'],
            'etat' => ['required', Rule::in(['disponible', 'maintenance', 'hors_service'])],
        ];
    }
}
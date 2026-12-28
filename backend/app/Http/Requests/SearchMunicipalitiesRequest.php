<?php

namespace App\Http\Requests;

use App\Models\Municipality;
use Illuminate\Foundation\Http\FormRequest;

class SearchMunicipalitiesRequest extends FormRequest
{
    /**
     * Normaliza antes de validar: así los signos no cuentan para el mínimo ni
     * llegan al LIKE, donde «%» y «_» son comodines.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('search'))) {
            $this->merge(['search' => Municipality::normalize($this->input('search'))]);
        }
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'search' => ['required', 'string', 'min:2', 'max:100'],
        ];
    }
}

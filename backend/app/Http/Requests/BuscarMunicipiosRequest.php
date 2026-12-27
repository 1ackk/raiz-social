<?php

namespace App\Http\Requests;

use App\Models\Municipality;
use Illuminate\Foundation\Http\FormRequest;

class BuscarMunicipiosRequest extends FormRequest
{
    /**
     * Normaliza antes de validar: así los signos no cuentan para el mínimo ni
     * llegan al LIKE, donde «%» y «_» son comodines.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('buscar'))) {
            $this->merge(['buscar' => Municipality::normalize($this->input('buscar'))]);
        }
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'buscar' => ['required', 'string', 'min:2', 'max:100'],
        ];
    }
}

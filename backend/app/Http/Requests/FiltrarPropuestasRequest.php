<?php

namespace App\Http\Requests;

use App\Enums\EstadoPropuesta;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FiltrarPropuestasRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'bandeja' => ['nullable', 'string', 'in:recibidas,enviadas'],
            'estado' => ['nullable', Rule::enum(EstadoPropuesta::class)],
        ];
    }
}

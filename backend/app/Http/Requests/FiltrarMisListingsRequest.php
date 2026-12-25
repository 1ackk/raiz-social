<?php

namespace App\Http\Requests;

use App\Enums\EstadoListing;
use App\Enums\TipoListing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FiltrarMisListingsRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'estado' => ['nullable', Rule::enum(EstadoListing::class)],
            'tipo' => ['nullable', Rule::enum(TipoListing::class)],
        ];
    }
}

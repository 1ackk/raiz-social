<?php

namespace App\Http\Requests;

use App\Enums\FormatoListing;
use App\Enums\TipoListing;
use App\Rules\EspecieNoInvasora;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicarListingRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'tipo' => ['required', Rule::enum(TipoListing::class)],
            'formato' => ['required', Rule::enum(FormatoListing::class)],
            'especie' => ['bail', 'required', 'string', 'max:120', new EspecieNoInvasora],
            'tipo_planta_id' => ['bail', 'required', 'integer', 'exists:tipos_planta,id'],
            'descripcion' => ['required', 'string', 'max:1000'],
            'fotos' => ['bail', 'required', 'array', 'max:5'],
            // El tipo se mira en el contenido, no en la extensión. Tamaño en kilobytes
            'fotos.*' => ['bail', 'required', 'file', 'mimes:jpg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tipo_planta_id.exists' => 'Elige un tipo de planta de la lista.',
            'fotos.required' => 'Añade al menos una foto.',
            'fotos.max' => 'Puedes subir 5 fotos como máximo.',
            'fotos.*.mimes' => 'La foto tiene que ser JPG, PNG o WebP.',
            'fotos.*.max' => 'La foto no puede pesar más de 5 MB.',
            // PHP la descarta si supera su propio límite (upload_max_filesize)
            'fotos.*.uploaded' => 'No se ha podido subir la foto. Comprueba que no pesa más de 5 MB.',
        ];
    }
}

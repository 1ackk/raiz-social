<?php

namespace App\Http\Requests;

use App\Enums\ListingFormat;
use App\Enums\ListingType;
use App\Rules\NotInvasiveSpecies;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(ListingType::class)],
            'format' => ['required', Rule::enum(ListingFormat::class)],
            'species' => ['bail', 'required', 'string', 'max:120', new NotInvasiveSpecies],
            'plant_type_id' => ['bail', 'required', 'integer', 'exists:plant_types,id'],
            'description' => ['required', 'string', 'max:1000'],
            'photos' => ['bail', 'required', 'array', 'max:5'],
            // El tipo se mira en el contenido, no en la extensión. Tamaño en kilobytes
            'photos.*' => ['bail', 'required', 'file', 'mimes:jpg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'plant_type_id.exists' => 'Elige un tipo de planta de la lista.',
            'photos.required' => 'Añade al menos una foto.',
            'photos.max' => 'Puedes subir 5 fotos como máximo.',
            'photos.*.mimes' => 'La foto tiene que ser JPG, PNG o WebP.',
            'photos.*.max' => 'La foto no puede pesar más de 5 MB.',
            // PHP la descarta si supera su propio límite (upload_max_filesize)
            'photos.*.uploaded' => 'No se ha podido subir la foto. Comprueba que no pesa más de 5 MB.',
        ];
    }
}

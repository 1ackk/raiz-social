<?php

namespace App\Http\Resources;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Listing
 */
class ListingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tipo' => $this->type,
            'formato' => $this->format,
            'especie' => $this->species,
            'tipo_planta' => new TipoPlantaResource($this->plantType),
            'descripcion' => $this->description,
            'fotos' => FotoListingResource::collection($this->photos),
            'estado' => $this->status,
            'municipio' => new MunicipioResource($this->user->municipality),
            'usuario' => new UsuarioPublicoResource($this->user),
            'created_at' => $this->created_at,
        ];
    }
}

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
            'tipo' => $this->tipo,
            'formato' => $this->formato,
            'especie' => $this->especie,
            'tipo_planta' => new TipoPlantaResource($this->tipoPlanta),
            'descripcion' => $this->descripcion,
            'fotos' => FotoListingResource::collection($this->fotos),
            'estado' => $this->estado,
            'municipio' => new MunicipioResource($this->usuario->municipio),
            'usuario' => new UsuarioPublicoResource($this->usuario),
            'created_at' => $this->created_at,
        ];
    }
}

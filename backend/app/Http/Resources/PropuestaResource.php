<?php

namespace App\Http\Resources;

use App\Models\Propuesta;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Propuesta
 */
class PropuestaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'estado' => $this->estado,
            'mensaje' => $this->mensaje,
            'listing' => [
                'id' => $this->listing->id,
                'tipo' => $this->listing->tipo,
                'formato' => $this->listing->formato,
                'especie' => $this->listing->especie,
                'foto_url' => $this->listing->fotos->first()?->url(),
                'estado' => $this->listing->estado,
            ],
            'ofrece' => $this->ofrece(),
            'propietario' => new UsuarioPublicoResource($this->listing->usuario),
            'proponente' => new UsuarioPublicoResource($this->proponente),
            // Fijos hasta que existan completar y cancelar (T33), las valoraciones (T35) y el chat (T40)
            'confirmaciones' => ['propietario' => false, 'proponente' => false],
            'puede_valorar' => false,
            'mi_valoracion' => null,
            'mensajes_no_leidos' => 0,
            'created_at' => $this->created_at,
            // Fijas hasta que existan aceptar (T30) y completar y cancelar (T33)
            'aceptada_at' => null,
            'completada_at' => null,
            'cancelada_at' => null,
            'cancelada_por_id' => null,
        ];
    }

    /**
     * Lo que se da a cambio: una planta de «Mi jardín» o un listing.
     *
     * @return array<string, mixed>|null
     */
    private function ofrece(): ?array
    {
        if ($planta = $this->plantaOfrecida) {
            return [
                'origen' => 'planta',
                'id' => $planta->id,
                'especie' => $planta->especie,
                'foto_url' => $planta->fotoUrl(),
            ];
        }

        if ($listing = $this->listingOfrecido) {
            return [
                'origen' => 'listing',
                'id' => $listing->id,
                'especie' => $listing->especie,
                'foto_url' => $listing->fotos->first()?->url(),
            ];
        }

        return null;
    }
}

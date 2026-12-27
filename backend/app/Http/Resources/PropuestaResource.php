<?php

namespace App\Http\Resources;

use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Proposal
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
            'estado' => $this->status,
            'mensaje' => $this->message,
            'listing' => [
                'id' => $this->listing->id,
                'tipo' => $this->listing->type,
                'formato' => $this->listing->format,
                'especie' => $this->listing->species,
                'foto_url' => $this->listing->photos->first()?->url(),
                'estado' => $this->listing->status,
            ],
            'ofrece' => $this->ofrece(),
            'propietario' => new UsuarioPublicoResource($this->listing->user),
            'proponente' => new UsuarioPublicoResource($this->proposer),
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
        if ($planta = $this->offeredPlant) {
            return [
                'origen' => 'planta',
                'id' => $planta->id,
                'especie' => $planta->species,
                'foto_url' => $planta->photoUrl(),
            ];
        }

        if ($listing = $this->offeredListing) {
            return [
                'origen' => 'listing',
                'id' => $listing->id,
                'especie' => $listing->species,
                'foto_url' => $listing->photos->first()?->url(),
            ];
        }

        return null;
    }
}

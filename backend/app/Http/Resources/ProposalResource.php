<?php

namespace App\Http\Resources;

use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Proposal
 */
class ProposalResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'message' => $this->message,
            'listing' => [
                'id' => $this->listing->id,
                'type' => $this->listing->type,
                'format' => $this->listing->format,
                'species' => $this->listing->species,
                'photo_url' => $this->listing->photos->first()?->url(),
                'status' => $this->listing->status,
            ],
            'offered' => $this->offered(),
            'owner' => new PublicUserResource($this->listing->user),
            'proposer' => new PublicUserResource($this->proposer),
            // Fijos hasta que existan completar y cancelar (T33), las valoraciones (T35) y el chat (T40)
            'confirmations' => ['owner' => false, 'proposer' => false],
            'can_rate' => false,
            'my_rating' => null,
            'unread_messages' => 0,
            'created_at' => $this->created_at,
            // Fijas hasta que existan aceptar (T30) y completar y cancelar (T33)
            'accepted_at' => null,
            'completed_at' => null,
            'cancelled_at' => null,
            'cancelled_by_id' => null,
        ];
    }

    /**
     * Lo que se da a cambio: una planta de «Mi jardín» o un listing.
     *
     * @return array<string, mixed>|null
     */
    private function offered(): ?array
    {
        if ($plant = $this->offeredPlant) {
            return [
                'source' => 'plant',
                'id' => $plant->id,
                'species' => $plant->species,
                'photo_url' => $plant->photoUrl(),
            ];
        }

        if ($listing = $this->offeredListing) {
            return [
                'source' => 'listing',
                'id' => $listing->id,
                'species' => $listing->species,
                'photo_url' => $listing->photos->first()?->url(),
            ];
        }

        return null;
    }
}

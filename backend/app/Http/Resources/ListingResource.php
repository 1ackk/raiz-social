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
            'type' => $this->type,
            'format' => $this->format,
            'species' => $this->species,
            'plant_type' => new PlantTypeResource($this->plantType),
            'description' => $this->description,
            'photos' => ListingPhotoResource::collection($this->photos),
            'status' => $this->status,
            'municipality' => new MunicipalityResource($this->user->municipality),
            'user' => new PublicUserResource($this->user),
            'created_at' => $this->created_at,
        ];
    }
}

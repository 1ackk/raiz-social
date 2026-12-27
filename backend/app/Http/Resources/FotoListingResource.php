<?php

namespace App\Http\Resources;

use App\Models\ListingPhoto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ListingPhoto
 */
class FotoListingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'foto_url' => $this->url(),
        ];
    }
}

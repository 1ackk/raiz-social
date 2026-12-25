<?php

namespace App\Http\Resources;

use App\Models\FotoListing;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin FotoListing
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

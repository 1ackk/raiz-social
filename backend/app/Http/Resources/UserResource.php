<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * El usuario propio: el único sitio donde salen el correo y la fecha de nacimiento.
 *
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'birth_date' => $this->birth_date->toDateString(),
            'role' => $this->role,
            // Fijos hasta que existan el perfil (T32), las valoraciones (T35) y los avisos (T36)
            'photo_url' => null,
            'bio' => null,
            'municipality' => new MunicipalityResource($this->municipality),
            'reputation' => ['average' => null, 'completed_exchanges' => 0],
            'unread_notifications' => 0,
            'created_at' => $this->created_at,
        ];
    }
}

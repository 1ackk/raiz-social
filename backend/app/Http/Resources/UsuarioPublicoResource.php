<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Lo que ven los demás de un usuario: sin correo ni fecha de nacimiento.
 *
 * @mixin User
 */
class UsuarioPublicoResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            // Fijos hasta que existan el perfil (T32) y las valoraciones (T35)
            'foto_url' => null,
            'reputacion' => ['media' => null, 'intercambios_completados' => 0],
        ];
    }
}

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
class UsuarioResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'email' => $this->email,
            'fecha_nacimiento' => $this->fecha_nacimiento->toDateString(),
            'rol' => $this->rol,
            // Fijos hasta que existan el perfil (T32), las valoraciones (T35) y los avisos (T36)
            'foto_url' => null,
            'descripcion' => null,
            'municipio' => new MunicipioResource($this->municipio),
            'reputacion' => ['media' => null, 'intercambios_completados' => 0],
            'notificaciones_no_leidas' => 0,
            'created_at' => $this->created_at,
        ];
    }
}

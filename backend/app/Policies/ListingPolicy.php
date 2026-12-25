<?php

namespace App\Policies;

use App\Enums\EstadoListing;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ListingPolicy
{
    /**
     * También para visitantes. Los que no se pueden ver dan 404, no 403.
     */
    public function ver(?User $usuario, Listing $listing): Response
    {
        if ($listing->usuario->estaSuspendido()) {
            return Response::denyAsNotFound();
        }

        if ($listing->estado === EstadoListing::Retirado && $usuario?->id !== $listing->user_id) {
            return Response::denyAsNotFound();
        }

        return Response::allow();
    }

    public function retirar(User $usuario, Listing $listing): Response
    {
        return $usuario->id === $listing->user_id
            ? Response::allow()
            : Response::deny('Este listing no es tuyo.');
    }

    /**
     * Si está disponible se comprueba al crear la propuesta, porque da 409.
     */
    public function proponer(User $usuario, Listing $listing): Response
    {
        if ($listing->usuario->estaSuspendido()) {
            return Response::denyAsNotFound();
        }

        return $usuario->id === $listing->user_id
            ? Response::deny('No puedes proponerte un intercambio a ti mismo.')
            : Response::allow();
    }
}

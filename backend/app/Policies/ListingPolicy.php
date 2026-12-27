<?php

namespace App\Policies;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ListingPolicy
{
    /**
     * También para visitantes. Los que no se pueden ver dan 404, no 403.
     */
    public function view(?User $user, Listing $listing): Response
    {
        if ($listing->user->isSuspended()) {
            return Response::denyAsNotFound();
        }

        if ($listing->status === ListingStatus::Withdrawn && $user?->id !== $listing->user_id) {
            return Response::denyAsNotFound();
        }

        return Response::allow();
    }

    public function withdraw(User $user, Listing $listing): Response
    {
        return $user->id === $listing->user_id
            ? Response::allow()
            : Response::deny('Este listing no es tuyo.');
    }

    /**
     * Si está disponible se comprueba al crear la propuesta, porque da 409.
     */
    public function propose(User $user, Listing $listing): Response
    {
        if ($listing->user->isSuspended()) {
            return Response::denyAsNotFound();
        }

        return $user->id === $listing->user_id
            ? Response::deny('No puedes proponerte un intercambio a ti mismo.')
            : Response::allow();
    }
}

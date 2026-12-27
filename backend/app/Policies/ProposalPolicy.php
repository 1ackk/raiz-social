<?php

namespace App\Policies;

use App\Models\Proposal;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProposalPolicy
{
    /**
     * Solo la ven las dos partes: quien propone y el dueño del listing.
     */
    public function ver(User $usuario, Proposal $propuesta): Response
    {
        return in_array($usuario->id, [$propuesta->proposer_id, $propuesta->listing->user_id], true)
            ? Response::allow()
            : Response::deny('Esta propuesta no es tuya.');
    }
}

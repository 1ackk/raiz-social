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
    public function view(User $user, Proposal $proposal): Response
    {
        return in_array($user->id, [$proposal->proposer_id, $proposal->listing->user_id], true)
            ? Response::allow()
            : Response::deny('Esta propuesta no es tuya.');
    }
}

<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Challenge;
use Illuminate\Auth\Access\HandlesAuthorization;

class ChallengePolicy
{
    use HandlesAuthorization;

    /**
     * Check if the user can view the details of a challenge.
     */
    public function view(User $user, Challenge $challenge)
    {
        return $user->isAdmin() || $user->isCoach() || $user->isContestant();
    }

    /**
     * Check if the user can submit a proposed solution.
     */
    public function submitSolution(User $user, Challenge $challenge)
    {
        return $user->isCoach() || $user->isContestant();
    }
}

<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Challenge;
use Illuminate\Auth\Access\HandlesAuthorization;

class ChallengePolicy
{
    use HandlesAuthorization;

    /**
     * Vérifie si l'utilisateur peut voir les détails d'un challenge.
     */
    public function view(User $user, Challenge $challenge)
    {
        return $user->isAdmin() || $user->isCoach() || $user->isContestant();
    }

    /**
     * Vérifie si l'utilisateur peut soumettre une proposition de solution.
     */
    public function submitSolution(User $user, Challenge $challenge)
    {
        return $user->isCoach() || $user->isContestant();
    }
}

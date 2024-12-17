<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Team;
use Illuminate\Auth\Access\HandlesAuthorization;

class TeamPolicy
{
    use HandlesAuthorization;

    /**
     * Vérifie si l'utilisateur peut voir les détails d'une équipe.
     */
    public function view(User $user, Team $team)
    {
        return $user->isAdmin() || $user->isCoach() || $user->isContestant();
    }

    /**
     * Vérifie si l'utilisateur peut ajouter ou modifier un membre d'une équipe.
     */
    public function manageMembers(User $user, Team $team)
    {
        return $user->isCoach() && $user->teams->contains($team);
    }

    /**
     * Vérifie si l'utilisateur peut modifier la description de l'équipe.
     */
    public function updateDescription(User $user, Team $team)
    {
        return $user->isCoach() && $user->teams->contains($team);
    }

    /**
     * Vérifie si l'utilisateur peut ajouter ou modifier un visuel d'une équipe.
     */
    public function updateVisual(User $user, Team $team)
    {
        return $user->isCoach() && $user->teams->contains($team);
    }
}

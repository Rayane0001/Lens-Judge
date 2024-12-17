<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Competition;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompetitionPolicy
{
    use HandlesAuthorization;

    /**
     * Vérifie si l'utilisateur peut voir les détails d'une compétition.
     */
    public function view(User $user, Competition $competition)
    {
        return $user->isAdmin() || $user->isCoach() || $user->isContestant();
    }

    /**
     * Determine whether the user can manage competitions.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function manageCompetition(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Vérifie si l'utilisateur peut voir le rapport final d'une compétition.
     */
    public function viewReport(User $user, Competition $competition)
    {
        return $user->isAdmin() || $user->isCoach();
    }

    /**
     * Determine whether the user can see the competition.
     */
    public function viewCompetition(User $user, Competition $competition)
    {
        // Exemple : les rôles admin, coach et participant ont l'accès
        return in_array($user->role, ['admin', 'coach', 'participant']);
    }

    /**
     * Determine whether the user can submit a program.
     */
    public function submitProgram(User $user, Competition $competition)
    {
        return $user->isCoach();
    }
}

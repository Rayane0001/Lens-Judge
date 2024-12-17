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
     * Vérifie si l'utilisateur peut gérer les compétitions (administrateur).
     */
    public function manage(User $user)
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
     * Détermine si l'utilisateur peut voir la compétition.
     */
    public function viewCompetition(User $user, Competition $competition)
    {
        // Exemple : les rôles admin, coach et participant ont l'accès
        return in_array($user->role, ['admin', 'coach', 'participant']);
    }
}

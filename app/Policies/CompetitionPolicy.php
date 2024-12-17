<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Competition;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompetitionPolicy
{
    use HandlesAuthorization;

    /**
     * Check if the user can view the details of a competition.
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
     * Check if the user can view the final report of a competition.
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
        // Example: roles admin, coach, and participant have access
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

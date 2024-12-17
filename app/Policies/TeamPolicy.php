<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Team;
use Illuminate\Auth\Access\HandlesAuthorization;

class TeamPolicy
{
    use HandlesAuthorization;

    /**
     * Check if the user can view the details of a team.
     */
    public function view(User $user, Team $team)
    {
        return $user->isAdmin() || $user->isCoach() || $user->isContestant();
    }

    /**
     * Check if the user can add or edit a team member.
     */
    public function manageMembers(User $user, Team $team)
    {
        return $user->isCoach() && $user->teams->contains($team);
    }

    /**
     * Check if the user can update the team's description.
     */
    public function updateDescription(User $user, Team $team)
    {
        return $user->isCoach() && $user->teams->contains($team);
    }

    /**
     * Check if the user can add or update the team's visual.
     */
    public function updateVisual(User $user, Team $team)
    {
        return $user->isCoach() && $user->teams->contains($team);
    }
}

<?php

namespace App\Repositories;

use App\Models\Team;
use \Illuminate\Database\Eloquent\Collection;

/**
 * The TeamRepository class provides methods to interact with the Team model.
 * It implements the ITeamRepository interface.
 */
class TeamRepository implements ITeamRepository
{
    /**
     * Get the competition's teams.
     *
     * @param  int  $id
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTeams($id): Collection
    {
        return Team::query()->where('id_competition', $id)->get(); // Retrieve teams by competition ID
    }

    /**
     * Retrieve a team by its ID.
     *
     * @param  int  $id
     * @return \App\Models\Team
     */
    public function getTeamById(int $id): Team
    {
        return Team::findOrFail($id); // Retrieve a team by ID or fail
    }

    /**
     * Create a new team.
     *
     * @param  array  $data
     * @return \App\Models\Team
     */
    public function createTeam(array $data): Team
    {
        return Team::create($data); // Create a new team with the provided data
    }

    /**
     * Update an existing team.
     *
     * @param  int  $id
     * @param  array  $data
     * @return \App\Models\Team
     */
    public function updateTeam(int $id, array $data): Team
    {
        $team = $this->getTeamById($id); // Retrieve the team by ID
        $team->update($data); // Update the team with the provided data
        return $team;
    }

    /**
     * Delete a team.
     *
     * @param  int  $id
     * @return void
     */
    public function deleteTeam(int $id): void
    {
        $team = $this->getTeamById($id); // Retrieve the team by ID
        $team->delete(); // Delete the team
    }
}

<?php

namespace App\Repositories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Collection;

interface ITeamRepository
{
    /**
     * Retrieves all teams for a specific competition.
     *
     * @param  int  $id
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTeams(int $id): Collection;

    /**
     * Retrieves a team by its ID.
     *
     * @param  int  $id
     * @return \App\Models\Team
     */
    public function getTeamById(int $id): Team;

    /**
     * Creates a new team.
     *
     * @param  array  $data
     * @return \App\Models\Team
     */
    public function createTeam(array $data): Team;

    /**
     * Updates an existing team.
     *
     * @param  int  $id
     * @param  array  $data
     * @return \App\Models\Team
     */
    public function updateTeam(int $id, array $data): Team;

    /**
     * Deletes a team.
     *
     * @param  int  $id
     * @return void
     */
    public function deleteTeam(int $id): void;
}

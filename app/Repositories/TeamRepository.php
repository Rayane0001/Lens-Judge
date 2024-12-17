<?php

namespace App\Repositories;

use App\Models\Team;
use \Illuminate\Database\Eloquent\Collection;

class TeamRepository implements ITeamRepository
{
    /**
     * Get the competition's Team
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTeams($id): Collection
    {
        return Team::query()->where('id_competition', $id)->get();
    }

    /**
     * Récupère une équipe par son ID.
     *
     * @param  int  $id
     * @return \App\Models\Team
     */
    public function getTeamById(int $id): Team
    {
        return Team::findOrFail($id);
    }

    /**
     * Crée une nouvelle équipe.
     *
     * @param  array  $data
     * @return \App\Models\Team
     */
    public function createTeam(array $data): Team
    {
        return Team::create($data);
    }

    /**
     * Met à jour une équipe existante.
     *
     * @param  int  $id
     * @param  array  $data
     * @return \App\Models\Team
     */
    public function updateTeam(int $id, array $data): Team
    {
        $team = $this->getTeamById($id);
        $team->update($data);
        return $team;
    }

    /**
     * Supprime une équipe.
     *
     * @param  int  $id
     * @return void
     */
    public function deleteTeam(int $id): void
    {
        $team = $this->getTeamById($id);
        $team->delete();
    }
}

<?php

namespace App\Repositories;

use App\Models\Competition;

/**
 * The ICompetitionRepository interface defines the methods that a Competition repository should implement.
 */
interface ICompetitionRepository
{
    /**
     * Retrieve all competitions.
     *
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function all();

    /**
     * Find a competition by its ID.
     *
     * @param int $id
     * @return \App\Models\Competition|null
     */
    public function find($id);
}

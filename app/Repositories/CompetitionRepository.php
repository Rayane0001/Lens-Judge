<?php

namespace App\Repositories;

use App\Models\Competition;

/**
 * The CompetitionRepository class provides methods to interact with the Competition model.
 * It implements the ICompetitionRepository interface.
 */
class CompetitionRepository implements ICompetitionRepository
{
    /**
     * Retrieve all competitions.
     *
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function all()
    {
        return Competition::all(); // Retrieve all competitions
    }

    /**
     * Find a competition by its ID.
     *
     * @param int $id
     * @return \App\Models\Competition|null
     */
    public function find($id)
    {
        return Competition::find($id); // Retrieve a competition by ID
    }
}

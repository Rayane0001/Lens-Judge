<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Competition;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    /**
     * Affiche les informations d'une équipe spécifique.
     */
    public function show($competitionId, $teamId)
    {
        $competition = Competition::findOrFail($competitionId);
        $team = Team::with(['participants', 'problems'])->findOrFail($teamId);

        return view('teams.show', compact('competition', 'team'));
    }

    // Méthode index (inchangée)
    public function index($competitionId)
    {
        $competition = Competition::findOrFail($competitionId);
        $teams = $competition->teams()->with('problems')->get();

        return view('teams.index', compact('competition', 'teams'));
    }

    // Autres méthodes CRUD (create, store, edit, update, destroy) restent inchangées
}

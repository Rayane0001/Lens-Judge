<?php

namespace App\Http\Controllers;

use App\Models\Competition; // Assurez-vous d'importer le modèle Competition
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    /**
     * Afficher la compétition spécifique avec ses équipes et leurs données.
     */
    public function show(string $competitionId)
    {
        // Récupérer la compétition spécifique avec ses équipes et leurs données
        $competition = Competition::with([
            'teams' => function($query) {
                $query->with(['problems' => function($query) {
                    $query->select('number', 'tries', 'time', 'solved', 'score');
                }]);
            }
        ])->findOrFail($competitionId);

        // Formater les données de l'équipe et des problèmes
        $teams = $competition->teams->map(function($team) {
            $team->solved_count = $team->problems->where('solved', true)->count();
            $team->score = $team->problems->sum('score');
            $team->is_solved = $team->solved_count > 0;
            return $team;
        });

        // Retourner la vue avec la compétition et les données du leaderboard
        // Assurez-vous que la vue `competitions.show` existe
        return view('competitions.show', compact('competition', 'teams'));
    }

    /**
     * Afficher toutes les compétitions.
     */
    public function index()
    {
        // Récupérer toutes les compétitions
        $competitions = Competition::all();

        // Passer la variable à la vue
        return view('competitions.index', compact('competitions'));
    }
}

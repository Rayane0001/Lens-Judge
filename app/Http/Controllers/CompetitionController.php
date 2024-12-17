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
    public function index(Request $request)
    {
        // Récupérer les dates de début et fin de période depuis les paramètres GET (pour le filtre)
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        // Construire la requête de base avec tri par date décroissante
        $competitionsQuery = Competition::withCount(['teams', 'challenges'])
            ->orderBy('date_competition', 'desc');

        // Appliquer le filtre par période si les dates sont fournies
        if ($startDate && $endDate) {
            $competitionsQuery->whereBetween('date_competition', [$startDate, $endDate]);
        }

        // Exécuter la requête
        $competitions = $competitionsQuery->get();

        // Retourner la vue avec les données
        return view('competitions.index', compact('competitions', 'startDate', 'endDate'));
    }

    public function create()
    {
        return view('competitions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_competition' => 'required|date',
        ]);

        Competition::create($validated);

        return redirect()->route('competitions.index')->with('success', 'Compétition créée avec succès');
    }

    public function edit(Competition $competition)
    {
        return view('competitions.edit', compact('competition'));
    }

    public function update(Request $request, Competition $competition)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_competition' => 'required|date',
        ]);

        $competition->update($validated);

        return redirect()->route('competitions.index')->with('success', 'Compétition mise à jour avec succès');
    }

    public function destroy(Competition $competition)
    {
        $competition->delete();

        return redirect()->route('competitions.index')->with('success', 'Compétition supprimée avec succès');
    }

}

<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Submission;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CompetitionController extends Controller
{
    /**
     * Afficher la compétition spécifique avec ses équipes et leurs données.
     */
    public function show(string $idCompetition)
    {
        $competition = Competition::with([
            'teams' => function($query) {
                $query->with(['problems' => function($query) {
                    $query->select('number', 'tries', 'time', 'solved', 'score');
                }]);
            }
        ])->findOrFail($idCompetition);

        $user = auth()->user();

        // Vérifie si l'utilisateur est authentifié
        if (!$user) {
            abort(403, 'Accès interdit');
        }

        // Vérifie si l'utilisateur est admin, coach ou participant
        if (!in_array($user->role, ['admin', 'coach', 'participant'])) {
            abort(403, 'Accès interdit');
        }

        // Préparation des données pour le leaderboard
        $teams = $competition->teams->map(function($team) {
            $team->solved_count = $team->problems->where('solved', true)->count();
            $team->score = $team->problems->sum('score');
            return $team;
        })->sortByDesc('score')->values();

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

        return view('competitions.index', compact('competitions', 'startDate', 'endDate'));
    }

    public function showLeaderboard($competitionId)
    {
        $competition = Competition::findOrFail($competitionId);

        // Exemple de logique pour récupérer les classements
        $leaderboard = Submission::where('competition_id', $competitionId)
            ->selectRaw('team_id, SUM(points) as total_points')
            ->groupBy('team_id')
            ->orderByDesc('total_points')
            ->with('team') // Si une relation existe entre Submission et Team
            ->get();

        return view('leaderboard.index', compact('competition', 'leaderboard'));
    }

    /**
     * Créer une nouvelle compétition.
     */
    public function create()
    {
        // Vérifier si l'utilisateur est administrateur
        if (Gate::denies('manage-competition')) {
            abort(403, 'Accès interdit');
        }

        return view('competitions.create');
    }

    /**
     * Enregistrer une nouvelle compétition.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_competition' => 'required|date',
        ]);

        Competition::create($validated);

        return redirect()->route('competitions.index')->with('success', 'Compétition créée avec succès');
    }

    /**
     * Modifier une compétition.
     */
    public function edit(Competition $competition)
    {
        // Vérifier si l'utilisateur est administrateur
        if (Gate::denies('manage-competition')) {
            abort(403, 'Accès interdit');
        }

        return view('competitions.edit', compact('competition'));
    }

    /**
     * Mettre à jour une compétition.
     */
    public function update(Request $request, Competition $competition)
    {
        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_competition' => 'required|date',
        ]);

        $competition->update($validated);

        return redirect()->route('competitions.index')->with('success', 'Compétition mise à jour avec succès');
    }

    /**
     * Supprimer une compétition.
     */
    public function destroy(Competition $competition)
    {
        // Vérifier si l'utilisateur est administrateur
        if (Gate::denies('manage-competition')) {
            abort(403, 'Accès interdit');
        }

        $competition->delete();

        return redirect()->route('competitions.index')->with('success', 'Compétition supprimée avec succès');
    }
}

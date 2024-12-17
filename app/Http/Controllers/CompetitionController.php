<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CompetitionController extends Controller
{
    /**
     * Specifically show the competition with its teams and data.
     */
    public function show(string $idCompetition)
    {
        // Récupérer la compétition avec ses équipes
        $competition = Competition::with(['teams'])
            ->with(['challenges' => function ($query) use ($idCompetition) {
                // Récupérer uniquement les colonnes nécessaires pour les challenges
                $query->select('id', 'number', 'tries', 'time', 'is_correct', 'score', 'id_competition')
                    ->where('id_competition', $idCompetition);
            }])
            ->findOrFail($idCompetition);

        $user = auth()->user();

        // Vérifie si l'utilisateur est authentifié
        if (!$user) {
            abort(403, 'Accès interdit');
        }

        // Vérifie si l'utilisateur est admin, coach ou participant
        if (!in_array($user->role, ['admin', 'coach', 'participant'])) {
            abort(403, 'Accès interdit');
        }

        // Préparation des données des équipes
        $teams = $competition->teams->map(function ($team) {
            $team->solved_count = $team->submissions->where('is_correct', 1)->count();
            $team->score = $team->getTotalScoreAttribute();
            return $team;
        })->sortByDesc('score')->values();

        // Ajouter les noms des problèmes
        $challengeNames = [
            'prob-AccessPoints.pdf',
            'prob-BrexitNegotiations.pdf',
            'prob-CircuitBoardDesign.pdf',
            'prob-DatePickup.pdf',
            // Add more if needed
        ];

        // Define the $challenge variable (example: get the first challenge)
        $challenge = $competition->challenges->first();

        // Passer les données à la vue
        return view('competitions.show', compact('competition', 'teams', 'challengeNames', 'challenge'));
    }

    /**
     * Show all competitions.
     */
    public function index(Request $request)
    {
        // Retrieve the start and end dates from GET parameters (for filtering)
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        // Build the base query with sorting by descending date
        $competitionsQuery = Competition::withCount(['teams', 'challenges'])
            ->orderBy('date_competition', 'desc');

        // Apply the date filter if start and end dates are provided
        if ($startDate && $endDate) {
            $competitionsQuery->whereBetween('date_competition', [$startDate, $endDate]);
        }

        // Execute the query
        $competitions = $competitionsQuery->get();

        return view('competitions.index', compact('competitions', 'startDate', 'endDate'));
    }

    /**
     * Show the form to create a new competition.
     */
    public function create()
    {
        // Check if the user is an administrator
        if (Gate::denies('manage-competition')) {
            abort(403, 'Access denied');
        }

        return view('competitions.create');
    }

    /**
     * Store a new competition in the database.
     */
    public function store(Request $request)
    {
        // Validate the input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_competition' => 'required|date',
        ]);

        Competition::create($validated);

        return redirect()->route('competitions.index')->with('success', 'Competition successfully created');
    }

    /**
     * Show the form to edit a competition.
     */
    public function edit(Competition $competition)
    {
        // Check if the user is an administrator
        if (Gate::denies('manage-competition')) {
            abort(403, 'Access denied');
        }

        return view('competitions.edit', compact('competition'));
    }

    /**
     * Update a competition in the database.
     */
    public function update(Request $request, Competition $competition)
    {
        // Validate the input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_competition' => 'required|date',
        ]);

        $competition->update($validated);

        return redirect()->route('competitions.index')->with('success', 'Competition successfully updated');
    }

    /**
     * Delete a competition from the database.
     */
    public function destroy(Competition $competition)
    {
        // Check if the user is an administrator
        if (Gate::denies('manage-competition')) {
            abort(403, 'Access denied');
        }

        $competition->delete();

        return redirect()->route('competitions.index')->with('success', 'Competition successfully deleted');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Competition;
use App\Repositories\ITeamRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Display a listing of the teams for a specific competition.
     *
     * @param  int  $id
     * @return View
     */
    public function index(int $id): View
    {
        $teams = $this->teamRepo->getTeams($id); // Using the repository to fetch teams
        return view('competitions.teams.index', compact('teams')); // Returning the view with teams
    }

    /**
     * Display the specified team.
     *
     * @param  int  $id
     * @return View
     */
    public function show(int $id): View
    {
        $team = $this->teamRepo->getTeamById($id); // Fetching a single team by ID
        return view('competitions.teams.show', compact('team')); // Returning the view with the team details
    }

    /**
     * Show the form for creating a new team.
     *
     * @return View
     */
    public function create(): View
    {
        return view('competitions.teams.create'); // Returning the view to create a new team
    }

    /**
     * Store a newly created team in the database.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            // Add other validation rules as needed
        ]);

        $this->teamRepo->createTeam($data); // Creating the team using the repository

        return redirect()->route('competitions.teams.index')->with('success', 'Team created successfully!');
    }

    /**
     * Show the form for editing the specified team.
     *
     * @param  int  $id
     * @return View
     */
    public function edit(int $id): View
    {
        $team = $this->teamRepo->getTeamById($id); // Fetching the team for editing
        return view('competitions.teams.edit', compact('team')); // Returning the edit view with the team
    }

    /**
     * Updates a team's information within a specific competition.
     *
     * @param Request $request The HTTP request containing the team's updated data.
     * @param int $competitionId The ID of the competition to which the team belongs.
     * @param int $teamId The ID of the team to be updated.
     * @return RedirectResponse Redirects to the teams index page with a success message upon successful update.
     *
     * @throws ModelNotFoundException If the competition or team is not found.
     */
    public function update(Request $request, int $competitionId, int $teamId): RedirectResponse
    {
        $competition = Competition::findOrFail($competitionId);
        $team = Team::where('competition_id', $competitionId)->findOrFail($teamId);

        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'country_code' => 'required|string|size:2',
        ]);

        // Mise à jour des données
        $team->update($validated);

        return redirect()->route('teams.index', $competition->id)
            ->with('success', 'Équipe mise à jour avec succès.');
    }

    /**
     * Deletes a team from a competition if the authenticated user is authorized.
     *
     * @param int $competitionId The ID of the competition.
     * @param int $teamId The ID of the team to be deleted.
     * @return RedirectResponse Redirects to the teams index page with a success or error message.
     */
    public function destroy(int $competitionId, int $teamId): RedirectResponse
    {
        $competition = Competition::findOrFail($competitionId);
        $team = Team::where('competition_id', $competitionId)->findOrFail($teamId);

        // Vérifie si l'utilisateur connecté est le coach de l'équipe ou un admin
        $user = auth()->user();
        if (Gate::denies('delete-team', $team)) {
            return redirect()->route('teams.index', $competition->id)
                ->with('error', 'Vous n\'avez pas l\'autorisation de supprimer cette équipe.');
        }

        $team->delete();

        return redirect()->route('teams.index', $competition->id)
            ->with('success', 'Équipe supprimée avec succès.');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Autoriser tous les utilisateurs admin à gérer les équipes
        $this->middleware('role:admin')->only(['edit', 'destroy', 'addMember']);
    }
}

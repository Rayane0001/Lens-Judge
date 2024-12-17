<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TeamController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param  \App\Repositories\ITeamRepository  $teamRepo
     * @return void
     */
    public function __construct(private ITeamRepository $teamRepo) {}

    /**
     * Display a listing of the teams for a specific competition.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function index(int $id)
    {
        $teams = $this->teamRepo->getTeams($id); // Using the repository to fetch teams
        return view('competitions.teams.index', compact('teams')); // Returning the view with teams
    }

    /**
     * Display the specified team.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show(int $id)
    {
        $team = $this->teamRepo->getTeamById($id); // Fetching a single team by ID
        return view('competitions.teams.show', compact('team')); // Returning the view with the team details
    }

    /**
     * Show the form for creating a new team.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('competitions.teams.create'); // Returning the view to create a new team
    }

    /**
     * Store a newly created team in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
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
     * @return \Illuminate\View\View
     */
    public function edit(int $id)
    {
        $team = $this->teamRepo->getTeamById($id); // Fetching the team for editing
        return view('competitions.teams.edit', compact('team')); // Returning the edit view with the team
    }

    /**
     * Update the specified team in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $this->teamRepo->updateTeam($id, $data);

        return redirect()->route('competitions.teams.show', $id)->with('success', 'Team updated successfully!');
    }

    /**
     * Remove the specified team from the database.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(int $id)
    {
        $this->teamRepo->deleteTeam($id);

        return redirect()->route('competitions.teams.index')->with('success', 'Team deleted successfully!');
    }


    /**
     * Met à jour une équipe dans la base de données.
     */
    public function update(Request $request, $competitionId, $teamId)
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
     * Supprime une équipe de la base de données (accessible uniquement aux admins et coaches).
     */
    public function destroy($competitionId, $teamId)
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

    public function __construct()
    {
        // Autoriser tous les utilisateurs admin à gérer les équipes
        $this->middleware('role:admin')->only(['edit', 'destroy', 'addMember']);
    }

}

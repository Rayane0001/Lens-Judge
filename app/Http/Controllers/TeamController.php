<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Competition;
use App\Repositories\ITeamRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param  \App\Repositories\ITeamRepository  $teamRepo
     * @return void
     */
    public function __construct(private ITeamRepository $teamRepo) {
        // Allow all admin users to manage teams
        //$this->middleware('role:admin')->only(['edit', 'destroy', 'addMember']);
    }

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
        ]);
        $data['creation_date'] = now();
        $data['id_competition'] = 1;
        $data['id_coach'] = 1;
        $data['visuel'] = "https://via.placeholder.com/640x480.png/00ffaa?text=teams+Faker+iste";

        $this->teamRepo->createTeam($data); // Creating the team using the repository

        return redirect()->route('teams.show', 1)->with('success', 'Team created successfully!');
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
     * Update a team in the database.
     *
     * @param Request $request
     * @param int $teamId
     * @return RedirectResponse
     */
    public function update(Request $request, int $teamId): RedirectResponse
    {
        $team = $this->teamRepo->getTeamById($teamId);

        // Validate the data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:510',
        ]);
        $team->update($validated);

        return redirect()->route('teams.show', $teamId)
            ->with('success', 'Team updated successfully.');
    }

    /**
     * Delete a team from a competition if the authenticated user is authorized.
     *
     * @param int $teamId The ID of the team to be deleted.
     * @return RedirectResponse Redirects to the teams index page with a success or error message.
     */
    public function destroy(int $teamId): RedirectResponse
    {
        $team = $this->teamRepo->getTeamById($teamId);

        // Check if the authenticated user is the coach of the team or an admin
        /*$user = auth()->user();
        if (Gate::denies('delete-team', $team)) {
            return redirect()->route('teams.index', $team->id_competition)
                ->with('error', 'You do not have permission to delete this team.');
        }*/

        $team->delete();

        return redirect()->route('teams.index', $team->id_competition)
            ->with('success', 'Team deleted successfully.');
    }
}

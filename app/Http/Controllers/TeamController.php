<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TeamController extends Controller
{
    /**
     * Affiche les informations d'une équipe spécifique.
     */
    public function show($competitionId, $teamId)
    {
        $competition = Competition::findOrFail($competitionId);
        $team = Team::with('participants')->findOrFail($teamId);

        // Vérifie si l'utilisateur peut voir les détails de l'équipe
        if (Gate::denies('view-team', $team)) {
            abort(403, 'Vous n\'avez pas accès aux détails de cette équipe.');
        }

        return view('teams.show', compact('competition', 'team'));
    }

    /**
     * Affiche la liste des équipes pour une compétition spécifique.
     */
    public function index($competitionId)
    {
        $competition = Competition::findOrFail($competitionId);
        $teams = $competition->teams()->with('challenges')->get();

        return view('teams.index', compact('competition', 'teams'));
    }

    /**
     * Affiche les détails de l'équipe, avec des options selon le rôle de l'utilisateur connecté.
     */
    public function showTeamDetails($teamId)
    {
        $team = Team::findOrFail($teamId);
        $user = auth()->user(); // Récupère l'utilisateur connecté

        // Vérifie le rôle de l'utilisateur
        if ($user->isAdmin()) {
            $role = 'admin';
        } elseif ($user->isCoach()) {
            $role = 'coach';
        } elseif ($user->isContestant()) {
            $role = 'contestant';
        } else {
            $role = 'spectator';
        }

        return view('teams.details', compact('team', 'user', 'role'));
    }

    /**
     * Affiche le formulaire de création d'une équipe (accessible uniquement aux admins et coaches).
     */
    public function create($competitionId)
    {
        $competition = Competition::findOrFail($competitionId);

        // Vérifie si l'utilisateur est un administrateur ou un coach
        if (Gate::denies('create-team', $competition)) {
            abort(403, 'Accès interdit');
        }

        return view('teams.create', compact('competition'));
    }

    /**
     * Enregistre une nouvelle équipe dans la base de données.
     */
    public function store(Request $request, $competitionId)
    {
        $competition = Competition::findOrFail($competitionId);

        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'country_code' => 'required|string|size:2',
        ]);

        // Création de l'équipe
        $team = new Team($validated);
        $team->competition_id = $competition->id;
        $team->save();

        return redirect()->route('teams.index', $competition->id)
            ->with('success', 'Équipe créée avec succès.');
    }

    /**
     * Affiche le formulaire d'édition d'une équipe (accessible uniquement aux admins et coaches).
     */
    public function edit($competitionId, $teamId)
    {
        $team = Team::findOrFail($teamId);

        // Assurer que l'utilisateur est admin
        if (auth()->user()->role != 'admin') {
            return redirect()->route('teams.show', [$competitionId, $teamId])
                ->with('error', 'Vous n\'avez pas les permissions nécessaires pour modifier cette équipe.');
        }

        return view('teams.edit', compact('team'));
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

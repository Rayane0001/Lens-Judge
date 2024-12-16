<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\Submission;
use Illuminate\Http\Request;
use Chartisan\PHP\Chartisan;

class ProblemController extends Controller
{
    public function show($id)
    {
        // Récupérer les informations du problème
        $prob = Challenge::findOrFail($id);

        // Statistiques globales pour le problème
        $totalSubmissions = Submission::where('id_test', $id)->count();
        $acceptedSubmissions = Submission::where('id_test', $id)->where('is_correct', true)->count();

        // Logique de difficulté (fuzz)
        $difficulty = $this->mapDifficulty($prob->difficulty_level);

        // Graphique des statistiques (exemple simple avec Chartisan)
        $pieChart = Chartisan::build()
            ->labels(['Accepted', 'Wrong', 'Total'])
            ->dataset('Submissions', [$acceptedSubmissions, $totalSubmissions - $acceptedSubmissions, $totalSubmissions]);

        return view('problems.show', [
            'prob' => $prob,
            'total' => $totalSubmissions,
            'fuzz' => $difficulty,
            'pie' => $pieChart,
        ]);
    }

    // Fonction pour mapper les niveaux de difficulté
    private function mapDifficulty($difficulty)
    {
        return match (strtolower($difficulty)) {
            'very easy' => 1,
            'easy' => 2,
            'medium' => 3,
            'hard' => 4,
            default => 5,
        };
    }
}

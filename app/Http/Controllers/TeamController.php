<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\Submission;
use Illuminate\Http\Request;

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

        // Vous pouvez calculer les statistiques ici ou préparer un autre format de graphique
        // Exemple basique de statistiques sans Chartisan
        $statistics = [
            'total' => $totalSubmissions,
            'accepted' => $acceptedSubmissions,
            'rejected' => $totalSubmissions - $acceptedSubmissions,
        ];

        return view('problems.show', [
            'prob' => $prob,
            'statistics' => $statistics,
            'difficulty' => $difficulty,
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

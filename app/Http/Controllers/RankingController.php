<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use Illuminate\View\View;

class RankingController extends Controller
{

    /**
     * Display the ranking index view for a given competition.
     *
     * @param Competition $competition The competition instance to retrieve submissions for.
     * @return View The view displaying the competition's ranking.
     */
    public function index(Competition $competition): View
    {
        // Récupérer toutes les soumissions pour cette compétition
        $submissions = $competition->submissions()->with(['team', 'challenge'])->get();

        // Calculer le classement
        $teams = $this->calculateRanking($submissions);

        return view('ranking.index', compact('competition', 'teams'));
    }

    /**
     * Calculate the ranking of teams based on their submissions.
     *
     * This method organizes submissions by team, calculates the score based on
     * the number of successful challenges, and sums the submission times. It
     * then sorts the teams by score and submission time.
     *
     * @param array $submissions An array of submission objects.
     * @return array An associative array representing the ranking of teams.
     */
    private function calculateRanking($submissions): array
    {
        $ranking = [];

        // Organiser les soumissions par équipe
        foreach ($submissions as $submission) {
            $teamId = $submission->team_id;
            if (!isset($ranking[$teamId])) {
                $ranking[$teamId] = [
                    'team' => $submission->team->name,
                    'score' => 0,
                    'time' => 0,
                    'submissions' => []
                ];
            }

            // Calculer le score (nombre de challenges réussis)
            $ranking[$teamId]['submissions'][$submission->challenge_id] = $submission;
            if ($submission->result == 'success') {
                $ranking[$teamId]['score']++;
                $ranking[$teamId]['time'] += $submission->submission_date->timestamp; // Ajouter le temps de soumission
            }
        }

        // Trier par score, puis par temps de soumission
        uasort($ranking, function($a, $b) {
            if ($a['score'] == $b['score']) {
                return $a['time'] <=> $b['time']; // Si égalité, on trie par temps
            }
            return $b['score'] <=> $a['score']; // Sinon, on trie par score
        });

        return $ranking;
    }
}


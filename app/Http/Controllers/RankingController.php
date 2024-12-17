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
        // Retrieve all submissions for this competition
        $submissions = $competition->submissions()->with(['team', 'challenge'])->get();

        // Calculate the ranking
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

        // Organize submissions by team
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

            // Calculate the score (number of successful challenges)
            $ranking[$teamId]['submissions'][$submission->challenge_id] = $submission;
            if ($submission->result == 'success') {
                $ranking[$teamId]['score']++;
                $ranking[$teamId]['time'] += $submission->submission_date->timestamp; // Add submission time
            }
        }

        // Sort by score, then by submission time
        uasort($ranking, function($a, $b) {
            if ($a['score'] == $b['score']) {
                return $a['time'] <=> $b['time']; // If scores are equal, sort by time
            }
            return $b['score'] <=> $a['score']; // Otherwise, sort by score
        });

        return $ranking;
    }
}

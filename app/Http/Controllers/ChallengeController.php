<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Challenge;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChallengeController extends Controller
{
    /**
     * Displays the details of a specific challenge within a competition.
     *
     * @param int $competitionId The ID of the competition.
     * @param int $challengeId The ID of the challenge.
     * @return View The view displaying the competition and challenge details.
     */
    public function show(int $competitionId, int $challengeId): View
    {
        $competition = Competition::findOrFail($competitionId);
        $challenge = Challenge::findOrFail($challengeId);

        return view('competitions.challenges.show', compact('competition', 'challenge'));
    }
}

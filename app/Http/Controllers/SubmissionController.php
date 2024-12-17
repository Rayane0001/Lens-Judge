<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\Competition;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{

    /**
     * Handles the storage of a new submission for a given competition and challenge.
     *
     * Validates the uploaded solution file, creates a new submission record with the
     * current user's team ID, competition ID, challenge ID, and the current date.
     * The solution file is uploaded and stored, and the submission status is set to 'pending'.
     * Redirects to the challenge view page with a success message upon completion.
     *
     * @param Request $request The HTTP request instance containing submission data.
     * @param Competition $competition The competition instance related to the submission.
     * @param Challenge $challenge The challenge instance related to the submission.
     * @return RedirectResponse Redirects to the challenge view page with a success message.
     */
    public function store(Request $request, Competition $competition, Challenge $challenge): RedirectResponse
    {
        $request->validate([
            'solution_file' => 'required|file|mimes:zip,rar,pdf',
        ]);

        $submission = new Submission();
        $submission->id_team = auth()->user()->team_id;
        $submission->id_competition = $competition->id;
        $submission->id_challenge = $challenge->id;
        $submission->submission_date = now();
        $submission->solution_file = $submission->uploadSolution($request->file('solution_file')); // Stockage du fichier
        $submission->result = 'pending';
        $submission->save();

        return redirect()->route('competitions.challenges.show', [$competition->id, $challenge->id])
            ->with('message', 'Soumission réussie!');
    }
}

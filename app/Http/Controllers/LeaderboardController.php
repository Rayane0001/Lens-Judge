<?php

namespace App\Http\Controllers;

use App\Models\Team;

class LeaderboardController extends Controller
{
    public function index()
    {
        $teams = Team::with('submissions')->orderBy('score', 'desc')->get();

        return view('leaderboard.index', compact('teams'));
    }
}



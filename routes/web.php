<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\DiscussionThreadController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\TestController;
use App\Models\Competition;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\TeamController;


Route::get('/', function () {
    $competitions = Competition::all();
    return view('home', ['competitions' => $competitions]);
})->name('home');

Route::get('/a-propos', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', function (Request $request) {
    return view('contact-result', ['data' => $request->all()]);
})->name('contact.submit');

// Affichage des formulaires
Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');

// Inscription
Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('login')->with('success', 'Inscription réussie. Connectez-vous !');
});

// Connexion
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('dashboard.index');
    }

    return back()->withErrors(['email' => 'Les informations de connexion sont incorrectes.']);
});

// Déconnexion
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/edit', [DashboardController::class, 'edit'])->name('dashboard.edit');
    Route::post('/dashboard/update', [DashboardController::class, 'update'])->name('dashboard.update');
});


/* page CRUD */

// Route pour afficher toutes les compétitions
Route::get('/competitions/{id}', [CompetitionController::class, 'show'])->name('competitions.show');
Route::get('/competitions/{id}/edit', [CompetitionController::class, 'edit'])->name('competitions.edit');
Route::get('/competitions/{id}/destroy', [CompetitionController::class, 'destroy'])->name('competitions.destroy');


// Route pour afficher le classement d'une compétition
Route::get('/competitions/{competition}/ranking', [RankingController::class, 'index'])->name('competitions.ranking');

// Route pour afficher un challenge spécifique dans une compétition
Route::get('/competitions/{competition}/challenges/{challenge}', [ChallengeController::class, 'show'])->name('competitions.challenges.show');

// Route pour soumettre une réponse pour un challenge
Route::post('/competitions/{competition}/challenges/{challenge}/submit', [SubmissionController::class, 'store'])->name('competitions.challenges.submit');

/* thread */
Route::get('/thread-discussions/{id}', [DiscussionThreadController::class, 'index'])->name('thread');

/* team */
// Display the list of teams
Route::get('/competitions/teams/{id}', [TeamController::class, 'index'])->name('teams.index');

// Show the details of a team
Route::get('/teams/{id}', [TeamController::class, 'show'])->name('teams.show');

// Show the form to create a new team
Route::get('/teams/create/}', [TeamController::class, 'create'])->name('teams.create');

// Store a new team
Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');

// Show the form to edit a specific team
Route::get('/teams/{id}/edit', [TeamController::class, 'edit'])->name('teams.edit');

// Update a specific team
Route::put('/teams/{id}/update', [TeamController::class, 'update'])->name('teams.update');

// Delete a specific team
Route::delete('/teams/{id}/destroy', [TeamController::class, 'destroy'])->name('teams.destroy');

// Routes réservées aux admins
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/competitions', [CompetitionController::class, 'adminIndex'])->name('admin.competitions.index');
    Route::get('/admin/competitions/create', [CompetitionController::class, 'create'])->name('admin.competitions.create');
    Route::post('/admin/competitions', [CompetitionController::class, 'store'])->name('admin.competitions.store');
    Route::get('/admin/competitions/{id}/edit', [CompetitionController::class, 'edit'])->name('admin.competitions.edit');
    Route::put('/admin/competitions/{id}', [CompetitionController::class, 'update'])->name('admin.competitions.update');
    Route::delete('/admin/competitions/{id}', [CompetitionController::class, 'destroy'])->name('admin.competitions.destroy');
});

Route::middleware(['auth', 'can:isAdmin'])->group(function () {
    Route::get('challenges/{challenge}/tests', [TestController::class, 'index'])->name('tests.index');
    Route::get('challenges/{challenge}/tests/create', [TestController::class, 'create'])->name('tests.create');
    Route::post('challenges/{challenge}/tests', [TestController::class, 'store'])->name('tests.store');
    Route::delete('tests/{test}', [TestController::class, 'destroy'])->name('tests.destroy');
});

// Define the route for submitting a program
Route::post('/competitions/{competition}/challenges/{challenge}/submit', [SubmissionController::class, 'store'])->name('competitions.challenges.submit');
Route::get('/competitions/{competition}/challenges/{challenge}', [ChallengeController::class, 'show'])->name('competitions.challenges.show');

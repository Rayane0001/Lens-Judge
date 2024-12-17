<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Competition;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Policies\CompetitionPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication / authorization services.
     */
    public function boot()
    {
        $this->registerPolicies();

        // Définir les Gates pour les rôles

        // Vérifie si l'utilisateur peut voir les compétitions
        Gate::define('view-competition', function (User $user) {
            return $user->role === 'admin' || $user->role === 'coach' || $user->role === 'contestant';
        });

        // Vérifie si l'utilisateur peut gérer les compétitions
        Gate::define('manage-competition', function (User $user) {
            return $user->role === 'admin';
        });

        // Vérifie si l'utilisateur peut gérer les équipes
        Gate::define('manage-team', function (User $user, Team $team) {
            return $user->role === 'admin' || $user->role === 'coach' && $team->coach_id === $user->id;
        });
    }

    protected $policies = [
        Competition::class => CompetitionPolicy::class,
    ];
}
